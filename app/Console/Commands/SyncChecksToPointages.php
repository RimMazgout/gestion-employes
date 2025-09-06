<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Check;
use App\Models\Pointage;
use App\Models\User;
use App\Models\Utilisateur;
use Carbon\Carbon;

class SyncChecksToPointages extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'sync:checks-to-pointages {--from-date=} {--force}';

    /**
     * The console command description.
     */
    protected $description = 'Synchronise les données de la table checks vers la table pointages';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Début de la synchronisation checks → pointages');

        $fromDate = $this->option('from-date') 
            ? Carbon::parse($this->option('from-date'))
            : Carbon::today();

        $force = $this->option('force');

        // Récupérer les checks à synchroniser
        $checksQuery = Check::with('user')
            ->whereDate('scan_time', '>=', $fromDate)
            ->orderBy('scan_time');

        if (!$force) {
            // Exclure les checks déjà synchronisés
            $existingPointagesTimes = Pointage::whereDate('horaire', '>=', $fromDate)
                ->pluck('horaire')
                ->map(function($time) {
                    return Carbon::parse($time)->format('Y-m-d H:i:s');
                })
                ->toArray();

            $checksQuery->whereNotIn('scan_time', $existingPointagesTimes);
        }

        $checks = $checksQuery->get();

        if ($checks->isEmpty()) {
            $this->info('✅ Aucun check à synchroniser');
            return;
        }

        $this->info("📊 {$checks->count()} checks à synchroniser");

        $progressBar = $this->output->createProgressBar($checks->count());
        $progressBar->start();

        $synced = 0;
        $errors = 0;

        foreach ($checks as $check) {
            try {
                $this->syncCheck($check, $force);
                $synced++;
            } catch (\Exception $e) {
                $errors++;
                $this->error("\n❌ Erreur pour check ID {$check->id}: " . $e->getMessage());
            }
            
            $progressBar->advance();
        }

        $progressBar->finish();

        $this->newLine(2);
        $this->info("✅ Synchronisation terminée:");
        $this->info("   - Synchronisés: {$synced}");
        $this->info("   - Erreurs: {$errors}");
    }

    /**
     * Synchronise un check vers pointages
     */
    private function syncCheck(Check $check, $force = false)
    {
        $user = $check->user;
        
        if (!$user) {
            throw new \Exception("Utilisateur non trouvé pour le check");
        }

        // Vérifier si ce pointage existe déjà
        if (!$force) {
            $existing = Pointage::where('horaire', $check->scan_time)->first();
            if ($existing) {
                return; // Déjà synchronisé
            }
        }

        // Chercher ou créer l'utilisateur dans la table utilisateurs
        $utilisateur = Utilisateur::where('email', $user->email)->first();
        
        if (!$utilisateur) {
            $utilisateur = $this->createUtilisateur($user);
        }

        // Déterminer le type d'événement
        $typeEvenement = $this->determineEventType($check, $utilisateur);
        
        // Déterminer le statut
        $statut = $this->determineStatus($check->scan_time);

        // Créer ou mettre à jour le pointage
        Pointage::updateOrCreate(
            [
                'id_user' => $utilisateur->id_user,
                'horaire' => $check->scan_time,
            ],
            [
                'type_evenement' => $typeEvenement,
                'statut' => $statut,
            ]
        );
    }

    /**
     * Crée un utilisateur dans la table utilisateurs
     */
    private function createUtilisateur(User $user)
    {
        return Utilisateur::create([
            'email' => $user->email,
            'password' => $user->password,
            'nom' => $user->last_name ?? 'Nom',
            'prenom' => $user->first_name ?? 'Prénom',
            'role' => 'employe',
            'tel' => null,
            'age' => null,
        ]);
    }

    /**
     * Détermine le type d'événement selon les nouveaux horaires
     * Entrée: 9h00, Pause: 13h00-13h30, Sortie: 17h00
     */
    private function determineEventType(Check $check, Utilisateur $utilisateur)
    {
        // Si le check a un type spécifique
        if (isset($check->checkType)) {
            switch (strtolower($check->checkType)) {
                case 'in':
                case 'entrée':
                    return 'entrée';
                case 'out':
                case 'sortie':
                    return 'sortie';
                case 'break_start':
                    return 'pause_début';
                case 'break_end':
                    return 'pause_fin';
            }
        }

        // Déterminer automatiquement selon l'heure
        $heureScan = $check->scan_time->format('H:i');
        $dateScan = $check->scan_time->toDateString();

        // Vérifier les pointages existants de la journée
        $pointagesJour = Pointage::where('id_user', $utilisateur->id_user)
            ->whereDate('horaire', $dateScan)
            ->orderBy('horaire', 'asc')
            ->get();

        // Logique selon l'heure et les pointages existants
        if ($heureScan >= '08:00' && $heureScan <= '11:00') {
            // Plage d'entrée (8h-11h)
            $aEntree = $pointagesJour->where('type_evenement', 'entrée')->count() > 0;
            return $aEntree ? 'entrée' : 'entrée'; // Toujours entrée dans cette plage
        }

        if ($heureScan >= '12:30' && $heureScan <= '14:00') {
            // Plage pause déjeuner (12h30-14h)
            $aEntree = $pointagesJour->where('type_evenement', 'entrée')->count() > 0;
            $aPauseDebut = $pointagesJour->where('type_evenement', 'pause_début')->count() > 0;

            if (!$aEntree) return 'entrée';
            return $aPauseDebut ? 'pause_fin' : 'pause_début';
        }

        if ($heureScan >= '16:30' && $heureScan <= '18:00') {
            // Plage de sortie (16h30-18h)
            return 'sortie';
        }

        // Logique de basculement pour autres heures
        $dernierPointage = $pointagesJour->last();

        if (!$dernierPointage) {
            return 'entrée'; // Premier pointage de la journée
        }

        switch ($dernierPointage->type_evenement) {
            case 'entrée':
                // Après l'entrée, selon l'heure
                if ($heureScan >= '12:00' && $heureScan <= '14:30') {
                    return 'pause_début'; // Pause déjeuner
                }
                return 'sortie'; // Sortie directe si pas dans la plage pause

            case 'pause_début':
                return 'pause_fin'; // Fin de pause

            case 'pause_fin':
                return 'sortie'; // Sortie après la pause

            case 'sortie':
                return 'entrée'; // Retour après sortie

            default:
                return 'entrée';
        }
    }

    /**
     * Détermine le statut selon les nouveaux horaires
     * Entrée: 9h00 (tolérance 10min), Pause: 13h00-13h30, Sortie: 17h00
     */
    private function determineStatus($scanTime)
    {
        $heure = $scanTime->format('H:i');
        $tolerance = 10; // 10 minutes de tolérance

        // Horaires de référence
        $heureEntree = '09:00';      // Entrée à 9h
        $heurePauseDebut = '13:00';  // Pause à 13h
        $heurePauseFin = '13:30';    // Reprise à 13h30
        $heureSortie = '17:00';      // Sortie à 17h

        // Déterminer le type d'événement attendu selon l'heure
        if ($heure >= '08:00' && $heure <= '11:00') {
            // Plage d'entrée
            $limite = Carbon::createFromFormat('H:i', $heureEntree)->addMinutes($tolerance);
            $scan = Carbon::createFromFormat('H:i', $heure);
            return $scan->lte($limite) ? 'à temps' : 'retard';
        }

        if ($heure >= '12:30' && $heure <= '14:00') {
            // Plage pause déjeuner
            $limiteDebut = Carbon::createFromFormat('H:i', $heurePauseDebut)->addMinutes($tolerance);
            $limiteFin = Carbon::createFromFormat('H:i', $heurePauseFin)->addMinutes($tolerance);
            $scan = Carbon::createFromFormat('H:i', $heure);

            // Si c'est dans la plage de pause début (13h ± 10min)
            if ($scan->between(
                Carbon::createFromFormat('H:i', $heurePauseDebut)->subMinutes($tolerance),
                $limiteDebut
            )) {
                return 'à temps';
            }

            // Si c'est dans la plage de pause fin (13h30 ± 10min)
            if ($scan->between(
                Carbon::createFromFormat('H:i', $heurePauseFin)->subMinutes($tolerance),
                $limiteFin
            )) {
                return 'à temps';
            }

            return 'retard';
        }

        if ($heure >= '16:30' && $heure <= '18:00') {
            // Plage de sortie
            $limite = Carbon::createFromFormat('H:i', $heureSortie)->addMinutes($tolerance);
            $scan = Carbon::createFromFormat('H:i', $heure);
            return $scan->lte($limite) ? 'à temps' : 'retard';
        }

        // Pour les autres heures, considérer comme retard
        return 'retard';
    }


}
