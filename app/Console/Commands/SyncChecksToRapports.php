<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Check;
use App\Models\User;
use App\Models\Rapport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SyncChecksToRapports extends Command
{
    protected $signature = 'sync:checks-to-rapports';
    protected $description = 'Synchronise les scans QR vers rapports (sans doublons)';

    public function handle()
    {
        // Récupère les checks non traités
        $checks = Check::whereNull('rapport_id')->get();

        $processed = 0;
        $duplicates = 0;

        foreach ($checks as $check) {
            Log::info('Traitement du check', [
                'user_scan_id' => $check->user_scan_id,
                'scan_time' => $check->scan_time,
                'checkType' => $check->checkType
            ]);

            // 🔹 Cherche l'utilisateur
            $user = User::where('id', $check->user_scan_id)->first();

            if (!$user) {
                Log::warning("Utilisateur non trouvé", ['user_scan_id' => $check->user_scan_id]);
                continue;
            }

            // 🔹 Détermine le type d'événement
            $typeEvenement = $check->checkType === 'in' ? 'entrée' : 'sortie';

            // 🔹 Détermine le statut
            $statut = 'à temps';
            if ($check->checkType === 'in') {
                $retardLimit = Carbon::createFromTime(9, 10);
                $heureScan = Carbon::parse($check->scan_time);
                if ($heureScan->gt($retardLimit)) {
                    $statut = 'retard';
                }
            }

            // 🔹 Évite les doublons : vérifie si un rapport existe déjà
            $existing = Rapport::where('employe_id', $user->id)
                ->where('horaire', $check->scan_time)
                ->where('type_evenement', $typeEvenement)
                ->first();

            if ($existing) {
                Log::info('Doublon évité', [
                    'user_id' => $user->id,
                    'horaire' => $check->scan_time,
                    'type' => $typeEvenement
                ]);
                $duplicates++;
                // Marque quand même le check comme traité
                $check->update(['rapport_id' => $existing->id]);
                continue;
            }

            // 🔹 Crée le rapport
            try {
                $rapport = Rapport::create([
                    'employe_id' => $user->id,
                    'type_evenement' => $typeEvenement,
                    'statut' => $statut,
                    'horaire' => $check->scan_time,
                ]);

                Log::info('Rapport créé', [
                    'rapport_id' => $rapport->id,
                    'employe_id' => $user->id,
                    'horaire' => $check->scan_time,
                    'type' => $typeEvenement
                ]);

                // 🔹 Marque le check comme traité
                $check->update(['rapport_id' => $rapport->id]);
                $processed++;

            } catch (\Exception $e) {
                Log::error('Erreur création rapport', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("Synchronisation terminée.");
        $this->info("{$processed} nouveaux pointages ajoutés.");
        $this->info("{$duplicates} doublons évités.");
    }
}