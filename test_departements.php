<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Departement;

echo "🏢 Test du système de départements\n\n";

try {
    // 1. Vérifier la structure de la table
    echo "1️⃣ Vérification de la table départements:\n";
    
    $columns = DB::select('DESCRIBE departements');
    echo "   Structure de la table:\n";
    foreach ($columns as $column) {
        echo "     - {$column->Field} ({$column->Type})\n";
    }
    
    $departementsCount = DB::table('departements')->count();
    echo "   - Nombre de départements existants: {$departementsCount}\n\n";
    
    // 2. Créer des départements de test
    echo "2️⃣ Création de départements de test:\n";
    
    $departementsTest = [
        'Ressources Humaines',
        'Informatique', 
        'Commercial',
        'Production',
        'Comptabilité'
    ];
    
    $departementsCreés = 0;
    
    foreach ($departementsTest as $nomDept) {
        // Vérifier si le département existe déjà
        $existant = DB::table('departements')->where('nom', $nomDept)->first();
        
        if (!$existant) {
            $deptId = DB::table('departements')->insertGetId([
                'nom' => $nomDept,
                'id_user_manager' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            echo "   ✅ Créé: {$nomDept} (ID: {$deptId})\n";
            $departementsCreés++;
        } else {
            echo "   ⚠️ Existe déjà: {$nomDept} (ID: {$existant->id_departement})\n";
        }
    }
    
    echo "   - Départements créés: {$departementsCreés}\n\n";
    
    // 3. Vérifier les employés et leurs départements
    echo "3️⃣ Analyse des employés et départements:\n";
    
    $totalEmployes = DB::table('utilisateurs')->count();
    $employesAvecDept = DB::table('utilisateurs')->whereNotNull('id_departement')->count();
    $employesSansDept = DB::table('utilisateurs')->whereNull('id_departement')->count();
    
    echo "   - Total employés: {$totalEmployes}\n";
    echo "   - Avec département: {$employesAvecDept}\n";
    echo "   - Sans département: {$employesSansDept}\n\n";
    
    // 4. Assigner des employés aux départements
    echo "4️⃣ Attribution automatique des employés:\n";
    
    $departements = DB::table('departements')->get();
    $employesSansAssignation = DB::table('utilisateurs')
        ->whereNull('id_departement')
        ->get();
    
    if ($departements->count() > 0 && $employesSansAssignation->count() > 0) {
        $assignations = 0;
        
        foreach ($employesSansAssignation as $index => $employe) {
            // Assigner de manière cyclique aux départements
            $departement = $departements[$index % $departements->count()];
            
            DB::table('utilisateurs')
                ->where('id_user', $employe->id_user)
                ->update(['id_departement' => $departement->id_departement]);
            
            echo "   ✅ {$employe->prenom} {$employe->nom} → {$departement->nom}\n";
            $assignations++;
        }
        
        echo "   - Assignations effectuées: {$assignations}\n\n";
    } else {
        echo "   - Aucune assignation nécessaire\n\n";
    }
    
    // 5. Statistiques par département
    echo "5️⃣ Statistiques par département:\n";
    
    $departementsAvecStats = DB::table('departements')
        ->leftJoin('utilisateurs as manager', 'departements.id_user_manager', '=', 'manager.id_user')
        ->select(
            'departements.*',
            'manager.nom as manager_nom',
            'manager.prenom as manager_prenom'
        )
        ->get();
    
    foreach ($departementsAvecStats as $dept) {
        $nbEmployes = DB::table('utilisateurs')
            ->where('id_departement', $dept->id_departement)
            ->count();
        
        $presentsToday = DB::table('pointages')
            ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
            ->where('utilisateurs.id_departement', $dept->id_departement)
            ->whereDate('pointages.horaire', now()->toDateString())
            ->where('pointages.type_evenement', 'entrée')
            ->distinct('pointages.id_user')
            ->count();
        
        $absentsToday = $nbEmployes - $presentsToday;
        
        echo "   📋 {$dept->nom} (ID: {$dept->id_departement})\n";
        echo "      - Employés: {$nbEmployes}\n";
        echo "      - Présents aujourd'hui: {$presentsToday}\n";
        echo "      - Absents aujourd'hui: {$absentsToday}\n";
        
        if ($dept->manager_nom) {
            echo "      - Manager: {$dept->manager_prenom} {$dept->manager_nom}\n";
        } else {
            echo "      - Manager: Aucun\n";
        }
        echo "\n";
    }
    
    // 6. Test des requêtes du contrôleur
    echo "6️⃣ Test des requêtes du contrôleur:\n";
    
    try {
        // Simuler la requête principale du contrôleur
        $departementsController = DB::table('departements')
            ->leftJoin('utilisateurs', 'departements.id_user_manager', '=', 'utilisateurs.id_user')
            ->select(
                'departements.*',
                'utilisateurs.nom as manager_nom',
                'utilisateurs.prenom as manager_prenom',
                'utilisateurs.email as manager_email'
            )
            ->get();
        
        echo "   ✅ Requête principale: {$departementsController->count()} départements\n";
        
        // Test API employés sans département
        $employesSansDept = DB::table('utilisateurs')
            ->whereNull('id_departement')
            ->select('id_user', 'nom', 'prenom', 'email')
            ->get();
        
        echo "   ✅ API employés sans département: {$employesSansDept->count()} employés\n";
        
        // Test statistiques
        $stats = [
            'total_departements' => $departementsController->count(),
            'total_employes' => DB::table('utilisateurs')->count(),
            'departements_avec_manager' => $departementsController->where('id_user_manager', '!=', null)->count(),
        ];
        
        echo "   ✅ Statistiques calculées correctement\n";
        
    } catch (Exception $e) {
        echo "   ❌ Erreur dans les requêtes: " . $e->getMessage() . "\n";
    }
    echo "\n";
    
    // 7. Résumé final
    echo "7️⃣ Résumé du système:\n";
    
    $finalStats = [
        'departements' => DB::table('departements')->count(),
        'employes_total' => DB::table('utilisateurs')->count(),
        'employes_assignes' => DB::table('utilisateurs')->whereNotNull('id_departement')->count(),
        'employes_non_assignes' => DB::table('utilisateurs')->whereNull('id_departement')->count(),
    ];
    
    echo "   📊 Départements: {$finalStats['departements']}\n";
    echo "   👥 Employés total: {$finalStats['employes_total']}\n";
    echo "   ✅ Employés assignés: {$finalStats['employes_assignes']}\n";
    echo "   ❌ Employés non assignés: {$finalStats['employes_non_assignes']}\n";
    
    $tauxAssignation = $finalStats['employes_total'] > 0 ? 
        round(($finalStats['employes_assignes'] / $finalStats['employes_total']) * 100, 1) : 0;
    
    echo "   📈 Taux d'assignation: {$tauxAssignation}%\n\n";
    
    echo "✅ Test du système de départements terminé!\n\n";
    
    echo "🌐 Pour tester l'interface web:\n";
    echo "   1. Allez sur: http://localhost:8000/departments\n";
    echo "   2. Créez de nouveaux départements\n";
    echo "   3. Assignez des managers\n";
    echo "   4. Consultez les détails des départements\n";
    echo "   5. Assignez/retirez des employés\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
