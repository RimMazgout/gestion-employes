<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🎯 Test final de l'intégration QR → Pointages\n\n";

try {
    echo "1️⃣ Vérification des tables:\n";
    
    // Compter les enregistrements
    $usersCount = DB::table('users')->count();
    $checksCount = DB::table('checks')->count();
    $utilisateursCount = DB::table('utilisateurs')->count();
    $pointagesCount = DB::table('pointages')->count();
    
    echo "   - Users: {$usersCount}\n";
    echo "   - Checks: {$checksCount}\n";
    echo "   - Utilisateurs: {$utilisateursCount}\n";
    echo "   - Pointages: {$pointagesCount}\n\n";
    
    echo "2️⃣ Vérification de la synchronisation:\n";
    
    // Vérifier que chaque check a un pointage correspondant
    $checksWithUsers = DB::table('checks')
        ->join('users', 'checks.user_scan_id', '=', 'users.id')
        ->select('checks.*', 'users.email')
        ->get();
    
    $syncedCount = 0;
    foreach ($checksWithUsers as $check) {
        $utilisateur = DB::table('utilisateurs')->where('email', $check->email)->first();
        if ($utilisateur) {
            $pointage = DB::table('pointages')
                ->where('id_user', $utilisateur->id_user)
                ->where('horaire', $check->scan_time)
                ->first();
            
            if ($pointage) {
                $syncedCount++;
            }
        }
    }
    
    echo "   - Checks synchronisés: {$syncedCount}/{$checksCount}\n";
    echo "   - Taux de synchronisation: " . round(($syncedCount / max($checksCount, 1)) * 100, 1) . "%\n\n";
    
    echo "3️⃣ Statistiques du jour:\n";
    $today = Carbon::today();
    $todayStats = [
        'total' => DB::table('pointages')->whereDate('horaire', $today)->count(),
        'entrees' => DB::table('pointages')->whereDate('horaire', $today)->where('type_evenement', 'entrée')->count(),
        'sorties' => DB::table('pointages')->whereDate('horaire', $today)->where('type_evenement', 'sortie')->count(),
        'pauses_debut' => DB::table('pointages')->whereDate('horaire', $today)->where('type_evenement', 'pause_début')->count(),
        'pauses_fin' => DB::table('pointages')->whereDate('horaire', $today)->where('type_evenement', 'pause_fin')->count(),
        'retards' => DB::table('pointages')->whereDate('horaire', $today)->where('statut', 'retard')->count(),
    ];
    
    echo "   - Total aujourd'hui: {$todayStats['total']}\n";
    echo "   - Entrées: {$todayStats['entrees']}\n";
    echo "   - Sorties: {$todayStats['sorties']}\n";
    echo "   - Pauses début: {$todayStats['pauses_debut']}\n";
    echo "   - Pauses fin: {$todayStats['pauses_fin']}\n";
    echo "   - Retards: {$todayStats['retards']}\n\n";
    
    echo "4️⃣ Derniers pointages:\n";
    $recentPointages = DB::table('pointages')
        ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
        ->select('pointages.*', 'utilisateurs.prenom', 'utilisateurs.nom', 'utilisateurs.email')
        ->orderBy('pointages.horaire', 'desc')
        ->limit(5)
        ->get();
    
    foreach ($recentPointages as $pointage) {
        $horaire = Carbon::parse($pointage->horaire)->format('d/m/Y H:i');
        echo "   - {$pointage->prenom} {$pointage->nom}: {$pointage->type_evenement} à {$horaire} ({$pointage->statut})\n";
    }
    
    echo "\n5️⃣ Test de la requête du controller:\n";
    
    // Simuler la requête du PointageController
    $controllerQuery = DB::table('pointages')
        ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
        ->select('pointages.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
        ->orderBy('pointages.horaire', 'desc')
        ->limit(3)
        ->get();
    
    echo "   - Requête controller: " . ($controllerQuery->count() > 0 ? "✅ Fonctionne" : "❌ Échoue") . "\n";
    echo "   - Nombre de résultats: {$controllerQuery->count()}\n";
    
    if ($controllerQuery->count() > 0) {
        $first = $controllerQuery->first();
        echo "   - Premier résultat: {$first->prenom} {$first->nom} - {$first->type_evenement}\n";
    }
    
    echo "\n6️⃣ Résumé de l'intégration:\n";
    
    $status = "✅ SUCCÈS";
    $issues = [];
    
    if ($checksCount == 0) {
        $issues[] = "Aucun check trouvé";
    }
    
    if ($pointagesCount == 0) {
        $issues[] = "Aucun pointage trouvé";
        $status = "❌ ÉCHEC";
    }
    
    if ($syncedCount < $checksCount) {
        $issues[] = "Synchronisation incomplète";
    }
    
    if ($controllerQuery->count() == 0) {
        $issues[] = "Requête controller échoue";
        $status = "❌ ÉCHEC";
    }
    
    echo "   - Statut global: {$status}\n";
    
    if (!empty($issues)) {
        echo "   - Problèmes détectés:\n";
        foreach ($issues as $issue) {
            echo "     • {$issue}\n";
        }
    }
    
    echo "\n🎉 Instructions pour l'utilisateur:\n";
    echo "   1. Allez sur http://localhost:8000/pointages\n";
    echo "   2. Cliquez sur 'Scanner QR' pour aller à l'app QR\n";
    echo "   3. Scannez un QR code dans l'app\n";
    echo "   4. Revenez et cliquez sur 'Synchroniser'\n";
    echo "   5. Les nouveaux pointages apparaîtront automatiquement\n\n";
    
    echo "✅ Test final terminé!\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
