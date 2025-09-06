<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🔍 Vérification des pointages pour l'interface\n\n";

try {
    // 1. Statistiques du jour
    $today = Carbon::today();
    echo "📊 Statistiques du jour ({$today->toDateString()}):\n";
    
    $stats = [
        'total_today' => DB::table('pointages')->whereDate('horaire', $today)->count(),
        'entrees_today' => DB::table('pointages')->whereDate('horaire', $today)
            ->where('type_evenement', 'entrée')->count(),
        'sorties_today' => DB::table('pointages')->whereDate('horaire', $today)
            ->where('type_evenement', 'sortie')->count(),
        'retards_today' => DB::table('pointages')->whereDate('horaire', $today)
            ->where('statut', 'retard')->count(),
    ];
    
    echo "   - Total aujourd'hui: {$stats['total_today']}\n";
    echo "   - Entrées: {$stats['entrees_today']}\n";
    echo "   - Sorties: {$stats['sorties_today']}\n";
    echo "   - Retards: {$stats['retards_today']}\n\n";
    
    // 2. Liste des pointages récents avec informations utilisateur
    echo "📋 Pointages récents (avec informations utilisateur):\n";
    $pointages = DB::table('pointages')
        ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
        ->select('pointages.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
        ->orderBy('pointages.horaire', 'desc')
        ->limit(10)
        ->get();
    
    if ($pointages->isEmpty()) {
        echo "   ❌ Aucun pointage trouvé!\n";
    } else {
        foreach ($pointages as $pointage) {
            echo "   - {$pointage->prenom} {$pointage->nom} ({$pointage->email})\n";
            echo "     Type: {$pointage->type_evenement}, Horaire: {$pointage->horaire}, Statut: {$pointage->statut}\n\n";
        }
    }
    
    // 3. Vérifier la structure pour l'affichage web
    echo "🔧 Vérification de la structure pour l'interface web:\n";
    
    // Test de la requête utilisée dans le controller
    $pointagesForWeb = DB::table('pointages')
        ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
        ->select('pointages.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
        ->orderBy('pointages.horaire', 'desc')
        ->limit(5)
        ->get();
    
    echo "   - Requête controller fonctionne: " . ($pointagesForWeb->count() > 0 ? "✅ OUI" : "❌ NON") . "\n";
    echo "   - Nombre de pointages retournés: {$pointagesForWeb->count()}\n";
    
    if ($pointagesForWeb->count() > 0) {
        $first = $pointagesForWeb->first();
        echo "   - Premier pointage: {$first->prenom} {$first->nom} - {$first->type_evenement} - {$first->horaire}\n";
    }
    
    echo "\n✅ Vérification terminée!\n";
    echo "\n💡 Pour voir les pointages dans l'interface web:\n";
    echo "   1. Allez sur http://localhost:8000/pointages\n";
    echo "   2. Les pointages devraient maintenant être visibles\n";
    echo "   3. Si ce n'est pas le cas, vérifiez les logs Laravel\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
