<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🔄 Synchronisation forcée des checks vers pointages\n\n";

try {
    // 1. Récupérer tous les checks non synchronisés
    $checks = DB::table('checks')
        ->join('users', 'checks.user_scan_id', '=', 'users.id')
        ->select('checks.*', 'users.first_name', 'users.last_name', 'users.email', 'users.password')
        ->orderBy('checks.scan_time', 'asc')
        ->get();

    echo "📊 Trouvé {$checks->count()} checks à traiter\n\n";

    if ($checks->isEmpty()) {
        echo "❌ Aucun check trouvé!\n";
        exit;
    }

    $synced = 0;
    $errors = 0;

    foreach ($checks as $check) {
        $fullName = trim($check->first_name . ' ' . $check->last_name);
        echo "🔄 Traitement check ID {$check->id} - {$fullName} - {$check->scan_time}\n";

        try {
            // 1. Vérifier/créer l'utilisateur dans la table utilisateurs
            $utilisateur = DB::table('utilisateurs')->where('email', $check->email)->first();

            if (!$utilisateur) {
                echo "   👤 Création utilisateur: {$check->email}\n";

                $prenom = $check->first_name ?? 'Prénom';
                $nom = $check->last_name ?? 'Nom';
                
                $utilisateurId = DB::table('utilisateurs')->insertGetId([
                    'email' => $check->email,
                    'password' => $check->password,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'role' => 'employe',
                    'tel' => null,
                    'age' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $utilisateur = (object)[
                    'id_user' => $utilisateurId,
                    'email' => $check->email,
                    'prenom' => $prenom,
                    'nom' => $nom
                ];
                
                echo "   ✅ Utilisateur créé avec ID: {$utilisateurId}\n";
            } else {
                echo "   👤 Utilisateur existant: {$utilisateur->prenom} {$utilisateur->nom}\n";
            }

            // 2. Vérifier si le pointage existe déjà
            $existingPointage = DB::table('pointages')
                ->where('id_user', $utilisateur->id_user)
                ->where('horaire', $check->scan_time)
                ->first();

            if ($existingPointage) {
                echo "   ⚠️ Pointage déjà existant, ignoré\n";
                continue;
            }

            // 3. Déterminer le type d'événement selon les nouveaux horaires
            $heureScan = Carbon::parse($check->scan_time)->format('H:i');
            $dateScan = Carbon::parse($check->scan_time)->toDateString();

            // Vérifier les pointages existants de la journée
            $pointagesJour = DB::table('pointages')
                ->where('id_user', $utilisateur->id_user)
                ->whereDate('horaire', $dateScan)
                ->orderBy('horaire', 'asc')
                ->get();

            $typeEvenement = 'entrée'; // Par défaut

            // Logique selon l'heure et les pointages existants
            if ($heureScan >= '08:00' && $heureScan <= '11:00') {
                // Plage d'entrée (8h-11h) - toujours entrée
                $typeEvenement = 'entrée';
            }
            elseif ($heureScan >= '12:30' && $heureScan <= '14:00') {
                // Plage pause déjeuner (12h30-14h)
                $aEntree = $pointagesJour->where('type_evenement', 'entrée')->count() > 0;
                $aPauseDebut = $pointagesJour->where('type_evenement', 'pause_début')->count() > 0;

                if (!$aEntree) {
                    $typeEvenement = 'entrée'; // Pas encore d'entrée
                } else {
                    $typeEvenement = $aPauseDebut ? 'pause_fin' : 'pause_début';
                }
            }
            elseif ($heureScan >= '16:30' && $heureScan <= '18:00') {
                // Plage de sortie (16h30-18h) - toujours sortie
                $typeEvenement = 'sortie';
            }
            else {
                // Pour les autres heures, logique de basculement
                $dernierPointage = $pointagesJour->last();

                if ($dernierPointage) {
                    switch ($dernierPointage->type_evenement) {
                        case 'entrée':
                            $typeEvenement = 'pause_début';
                            break;
                        case 'pause_début':
                            $typeEvenement = 'pause_fin';
                            break;
                        case 'pause_fin':
                            $typeEvenement = 'sortie';
                            break;
                        case 'sortie':
                            $typeEvenement = 'entrée';
                            break;
                    }
                }
            }

            // 4. Déterminer le statut selon les nouveaux horaires
            $tolerance = 10; // 10 minutes de tolérance
            $heure = Carbon::parse($check->scan_time)->format('H:i');
            $scan = Carbon::createFromFormat('H:i', $heure);

            $statut = 'retard'; // Par défaut

            // Vérifier selon les plages horaires
            if ($heure >= '08:30' && $heure <= '11:00') {
                // Plage d'entrée
                $limite = Carbon::createFromFormat('H:i', '09:00')->addMinutes($tolerance); // 9h10
                $statut = $scan->lte($limite) ? 'à temps' : 'retard';
            }
            elseif ($heure >= '12:50' && $heure <= '13:40') {
                // Plage pause début
                $limite = Carbon::createFromFormat('H:i', '13:00')->addMinutes($tolerance); // 13h10
                $statut = $scan->lte($limite) ? 'à temps' : 'retard';
            }
            elseif ($heure >= '13:20' && $heure <= '14:00') {
                // Plage reprise après pause
                $limite = Carbon::createFromFormat('H:i', '13:30')->addMinutes($tolerance); // 13h40
                $statut = $scan->lte($limite) ? 'à temps' : 'retard';
            }
            elseif ($heure >= '16:50' && $heure <= '18:00') {
                // Plage de sortie
                $limite = Carbon::createFromFormat('H:i', '17:00')->addMinutes($tolerance); // 17h10
                $statut = $scan->lte($limite) ? 'à temps' : 'retard';
            }

            // 5. Créer le pointage
            $pointageId = DB::table('pointages')->insertGetId([
                'id_user' => $utilisateur->id_user,
                'type_evenement' => $typeEvenement,
                'horaire' => $check->scan_time,
                'statut' => $statut,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            echo "   ✅ Pointage créé: ID {$pointageId}, Type: {$typeEvenement}, Statut: {$statut}\n";
            $synced++;

        } catch (Exception $e) {
            echo "   ❌ Erreur: " . $e->getMessage() . "\n";
            $errors++;
        }
        
        echo "\n";
    }

    echo "🎯 Résultats:\n";
    echo "   - Synchronisés: {$synced}\n";
    echo "   - Erreurs: {$errors}\n";
    echo "   - Total traités: " . ($synced + $errors) . "\n\n";

    // Afficher les pointages créés
    $pointages = DB::table('pointages')
        ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
        ->select('pointages.*', 'utilisateurs.prenom', 'utilisateurs.nom')
        ->orderBy('pointages.horaire', 'desc')
        ->limit(10)
        ->get();

    echo "📋 Derniers pointages créés:\n";
    foreach ($pointages as $pointage) {
        echo "   - {$pointage->prenom} {$pointage->nom}: {$pointage->type_evenement} à {$pointage->horaire} ({$pointage->statut})\n";
    }

    echo "\n✅ Synchronisation terminée!\n";

} catch (Exception $e) {
    echo "❌ Erreur fatale: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
