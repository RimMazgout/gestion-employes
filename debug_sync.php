<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Check;
use App\Models\User;
use App\Models\Utilisateur;
use App\Models\Pointage;
use Carbon\Carbon;

echo "🔍 Diagnostic de synchronisation\n\n";

try {
    // 1. Vérifier les checks
    echo "📊 Vérification des checks:\n";
    $checksCount = DB::table('checks')->count();
    echo "   - Nombre total de checks: {$checksCount}\n";
    
    if ($checksCount > 0) {
        $latestCheck = DB::table('checks')->orderBy('id', 'desc')->first();
        echo "   - Dernier check ID: {$latestCheck->id}\n";
        echo "   - User ID: {$latestCheck->user_id}\n";
        echo "   - Scan time: {$latestCheck->scan_time}\n";
        echo "   - Check type: " . ($latestCheck->checkType ?? 'null') . "\n\n";
        
        // 2. Vérifier l'utilisateur correspondant
        echo "👤 Vérification de l'utilisateur:\n";
        $user = DB::table('users')->where('id', $latestCheck->user_id)->first();
        if ($user) {
            echo "   - User trouvé: {$user->name} ({$user->email})\n";
            echo "   - Role: " . ($user->role ?? 'null') . "\n";
        } else {
            echo "   - ❌ Utilisateur non trouvé!\n";
        }
        
        // 3. Vérifier si l'utilisateur existe dans utilisateurs
        echo "\n🔗 Vérification dans table utilisateurs:\n";
        if ($user) {
            $utilisateur = DB::table('utilisateurs')->where('email', $user->email)->first();
            if ($utilisateur) {
                echo "   - Utilisateur trouvé dans utilisateurs: {$utilisateur->prenom} {$utilisateur->nom}\n";
                echo "   - ID utilisateur: {$utilisateur->id_user}\n";
            } else {
                echo "   - ❌ Utilisateur non trouvé dans table utilisateurs!\n";
                echo "   - 🔧 Création de l'utilisateur...\n";
                
                // Créer l'utilisateur
                $parts = explode(' ', trim($user->name));
                $prenom = $parts[0] ?? 'Prénom';
                $nom = count($parts) > 1 ? end($parts) : 'Nom';
                
                $newUtilisateur = DB::table('utilisateurs')->insertGetId([
                    'email' => $user->email,
                    'password' => $user->password,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'role' => 'employe',
                    'tel' => null,
                    'age' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                echo "   - ✅ Utilisateur créé avec ID: {$newUtilisateur}\n";
                $utilisateur = (object)['id_user' => $newUtilisateur, 'email' => $user->email, 'prenom' => $prenom, 'nom' => $nom];
            }
        }
        
        // 4. Créer le pointage manuellement
        if (isset($utilisateur)) {
            echo "\n📝 Création du pointage:\n";
            
            // Déterminer le type d'événement
            $dernierPointage = DB::table('pointages')
                ->where('id_user', $utilisateur->id_user)
                ->whereDate('horaire', Carbon::parse($latestCheck->scan_time)->toDateString())
                ->orderBy('horaire', 'desc')
                ->first();
            
            $typeEvenement = 'entrée'; // Par défaut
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
            
            // Déterminer le statut
            $heure = Carbon::parse($latestCheck->scan_time)->format('H:i');
            $statut = (Carbon::createFromFormat('H:i', $heure)->lte(Carbon::createFromFormat('H:i', '08:15'))) ? 'à temps' : 'retard';
            
            echo "   - Type événement: {$typeEvenement}\n";
            echo "   - Statut: {$statut}\n";
            echo "   - Horaire: {$latestCheck->scan_time}\n";
            
            // Vérifier si le pointage existe déjà
            $existingPointage = DB::table('pointages')
                ->where('id_user', $utilisateur->id_user)
                ->where('horaire', $latestCheck->scan_time)
                ->first();
            
            if ($existingPointage) {
                echo "   - ⚠️ Pointage déjà existant!\n";
            } else {
                // Créer le pointage
                $pointageId = DB::table('pointages')->insertGetId([
                    'id_user' => $utilisateur->id_user,
                    'type_evenement' => $typeEvenement,
                    'horaire' => $latestCheck->scan_time,
                    'statut' => $statut,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                echo "   - ✅ Pointage créé avec ID: {$pointageId}\n";
            }
        }
    } else {
        echo "   - ❌ Aucun check trouvé!\n";
    }
    
    // 5. Vérifier les pointages
    echo "\n📋 Vérification des pointages:\n";
    $pointagesCount = DB::table('pointages')->count();
    echo "   - Nombre total de pointages: {$pointagesCount}\n";
    
    if ($pointagesCount > 0) {
        $latestPointage = DB::table('pointages')
            ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
            ->select('pointages.*', 'utilisateurs.prenom', 'utilisateurs.nom')
            ->orderBy('pointages.id_pointage', 'desc')
            ->first();
        
        echo "   - Dernier pointage: {$latestPointage->prenom} {$latestPointage->nom}\n";
        echo "   - Type: {$latestPointage->type_evenement}\n";
        echo "   - Horaire: {$latestPointage->horaire}\n";
        echo "   - Statut: {$latestPointage->statut}\n";
    }
    
    echo "\n✅ Diagnostic terminé!\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
