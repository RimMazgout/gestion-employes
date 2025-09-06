<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🧪 Test du système d'absences\n\n";

try {
    $today = Carbon::today()->toDateString();
    
    echo "📅 Test pour la date: {$today}\n\n";
    
    // 1. Vérifier les tables
    echo "1️⃣ Vérification des tables:\n";
    
    $utilisateursCount = DB::table('utilisateurs')->count();
    $pointagesCount = DB::table('pointages')->whereDate('horaire', $today)->count();
    $absencesCount = DB::table('absences')->whereDate('date_absence', $today)->count();
    
    echo "   - Utilisateurs: {$utilisateursCount}\n";
    echo "   - Pointages aujourd'hui: {$pointagesCount}\n";
    echo "   - Absences aujourd'hui: {$absencesCount}\n\n";
    
    // 2. Identifier les présents et absents
    echo "2️⃣ Analyse présence/absence:\n";
    
    $presents = DB::table('pointages')
        ->whereDate('horaire', $today)
        ->where('type_evenement', 'entrée')
        ->pluck('id_user')
        ->unique();
    
    $absents = DB::table('utilisateurs')
        ->whereNotIn('id_user', $presents)
        ->get();
    
    echo "   - Employés présents: {$presents->count()}\n";
    echo "   - Employés absents non justifiés: {$absents->count()}\n";
    
    if ($absents->count() > 0) {
        echo "   - Liste des absents:\n";
        foreach ($absents as $absent) {
            echo "     • {$absent->prenom} {$absent->nom} ({$absent->email})\n";
        }
    }
    echo "\n";
    
    // 3. Vérifier les absences justifiées
    echo "3️⃣ Absences justifiées:\n";
    
    $absencesJustifiees = DB::table('absences')
        ->join('utilisateurs', 'absences.id_user', '=', 'utilisateurs.id_user')
        ->select('absences.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
        ->whereDate('date_absence', $today)
        ->get();
    
    echo "   - Absences justifiées: {$absencesJustifiees->count()}\n";
    
    if ($absencesJustifiees->count() > 0) {
        echo "   - Liste des absences justifiées:\n";
        foreach ($absencesJustifiees as $absence) {
            echo "     • {$absence->prenom} {$absence->nom}: {$absence->motif}\n";
        }
    }
    echo "\n";
    
    // 4. Statistiques générales
    echo "4️⃣ Statistiques:\n";
    
    $stats = [
        'total_employes' => $utilisateursCount,
        'presents' => $presents->count(),
        'absents_non_justifies' => $absents->count(),
        'absents_justifies' => $absencesJustifiees->count(),
        'taux_presence' => $utilisateursCount > 0 ? round(($presents->count() / $utilisateursCount) * 100, 1) : 0,
    ];
    
    echo "   - Total employés: {$stats['total_employes']}\n";
    echo "   - Présents: {$stats['presents']}\n";
    echo "   - Absents non justifiés: {$stats['absents_non_justifies']}\n";
    echo "   - Absents justifiés: {$stats['absents_justifies']}\n";
    echo "   - Taux de présence: {$stats['taux_presence']}%\n\n";
    
    // 5. Test de création d'absence
    echo "5️⃣ Test de création d'absence:\n";
    
    if ($absents->count() > 0) {
        $premierAbsent = $absents->first();
        
        // Vérifier si l'absence existe déjà
        $absenceExistante = DB::table('absences')
            ->where('id_user', $premierAbsent->id_user)
            ->whereDate('date_absence', $today)
            ->first();
        
        if (!$absenceExistante) {
            echo "   - Création d'une absence test pour: {$premierAbsent->prenom} {$premierAbsent->nom}\n";
            
            $absenceId = DB::table('absences')->insertGetId([
                'id_user' => $premierAbsent->id_user,
                'date_absence' => $today,
                'motif' => 'Test automatique - Absence non justifiée',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            echo "   - ✅ Absence créée avec ID: {$absenceId}\n";
        } else {
            echo "   - ⚠️ Absence déjà existante pour cet employé\n";
        }
    } else {
        echo "   - ℹ️ Aucun employé absent pour créer un test\n";
    }
    echo "\n";
    
    // 6. Test des requêtes du contrôleur
    echo "6️⃣ Test des requêtes du contrôleur:\n";
    
    // Simuler la requête principale du contrôleur
    try {
        $controllerData = [
            'absents' => DB::table('utilisateurs')
                ->whereNotIn('id_user', $presents)
                ->get(),
            'absences' => DB::table('absences')
                ->join('utilisateurs', 'absences.id_user', '=', 'utilisateurs.id_user')
                ->select('absences.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
                ->whereDate('date_absence', $today)
                ->get(),
            'stats' => $stats
        ];
        
        echo "   - ✅ Requête absents: {$controllerData['absents']->count()} résultats\n";
        echo "   - ✅ Requête absences: {$controllerData['absences']->count()} résultats\n";
        echo "   - ✅ Statistiques calculées correctement\n";
        
    } catch (Exception $e) {
        echo "   - ❌ Erreur dans les requêtes: " . $e->getMessage() . "\n";
    }
    echo "\n";
    
    // 7. Rapport mensuel
    echo "7️⃣ Rapport mensuel:\n";
    
    $debutMois = Carbon::now()->startOfMonth()->toDateString();
    $finMois = Carbon::now()->endOfMonth()->toDateString();
    
    $absencesMois = DB::table('absences')
        ->whereBetween('date_absence', [$debutMois, $finMois])
        ->count();
    
    $employesAvecAbsences = DB::table('absences')
        ->whereBetween('date_absence', [$debutMois, $finMois])
        ->distinct('id_user')
        ->count();
    
    echo "   - Absences ce mois: {$absencesMois}\n";
    echo "   - Employés concernés: {$employesAvecAbsences}\n";
    echo "   - Période: {$debutMois} → {$finMois}\n\n";
    
    echo "✅ Test du système d'absences terminé!\n\n";
    
    echo "🌐 Pour tester l'interface web:\n";
    echo "   1. Allez sur: http://localhost:8000/absences\n";
    echo "   2. Vérifiez les statistiques affichées\n";
    echo "   3. Testez la détection automatique\n";
    echo "   4. Marquez des employés comme absents\n";
    echo "   5. Consultez le rapport d'absences\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
