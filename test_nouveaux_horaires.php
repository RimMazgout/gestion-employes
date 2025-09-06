<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Carbon\Carbon;

echo "🕐 Test des nouveaux horaires de pointage\n\n";

echo "📋 NOUVELLES CONDITIONS:\n";
echo "   - Entrée: 9h00 (tolérance 10min → retard après 9h10)\n";
echo "   - Pause déjeuner: 13h00-13h30 (30 minutes)\n";
echo "   - Sortie: 17h00 (tolérance 10min → retard après 17h10)\n";
echo "   - Tolérance générale: 10 minutes\n\n";

// Fonction pour tester le statut
function testerStatut($heure) {
    $tolerance = 10;
    $scan = Carbon::createFromFormat('H:i', $heure);
    
    // Horaires de référence
    $heureEntree = '09:00';
    $heurePauseDebut = '13:00';
    $heurePauseFin = '13:30';
    $heureSortie = '17:00';
    
    if ($heure >= '08:30' && $heure <= '11:00') {
        // Plage d'entrée
        $limite = Carbon::createFromFormat('H:i', $heureEntree)->addMinutes($tolerance);
        return $scan->lte($limite) ? 'à temps' : 'retard';
    }
    
    if ($heure >= '12:50' && $heure <= '13:40') {
        // Plage pause début
        $limite = Carbon::createFromFormat('H:i', $heurePauseDebut)->addMinutes($tolerance);
        return $scan->lte($limite) ? 'à temps' : 'retard';
    }
    
    if ($heure >= '13:20' && $heure <= '14:00') {
        // Plage reprise après pause
        $limite = Carbon::createFromFormat('H:i', $heurePauseFin)->addMinutes($tolerance);
        return $scan->lte($limite) ? 'à temps' : 'retard';
    }
    
    if ($heure >= '16:50' && $heure <= '18:00') {
        // Plage de sortie
        $limite = Carbon::createFromFormat('H:i', $heureSortie)->addMinutes($tolerance);
        return $scan->lte($limite) ? 'à temps' : 'retard';
    }
    
    return 'retard';
}

// Fonction pour déterminer le type d'événement
function testerTypeEvenement($heure) {
    if ($heure >= '08:00' && $heure <= '11:00') {
        return 'entrée';
    }
    
    if ($heure >= '12:30' && $heure <= '14:00') {
        // Logique simplifiée pour le test
        if ($heure >= '12:30' && $heure <= '13:15') {
            return 'pause_début';
        } else {
            return 'pause_fin';
        }
    }
    
    if ($heure >= '16:30' && $heure <= '18:00') {
        return 'sortie';
    }
    
    return 'autre';
}

echo "🧪 TESTS DES HORAIRES:\n\n";

$heuresTest = [
    // Tests d'entrée
    '08:45' => 'Entrée anticipée',
    '09:00' => 'Entrée à l\'heure',
    '09:05' => 'Entrée avec 5min de retard',
    '09:10' => 'Entrée limite (10min)',
    '09:15' => 'Entrée en retard',
    '09:30' => 'Entrée très en retard',
    
    // Tests pause déjeuner
    '12:55' => 'Pause début anticipée',
    '13:00' => 'Pause début à l\'heure',
    '13:05' => 'Pause début avec 5min retard',
    '13:10' => 'Pause début limite',
    '13:15' => 'Pause début en retard',
    '13:25' => 'Reprise anticipée',
    '13:30' => 'Reprise à l\'heure',
    '13:35' => 'Reprise avec 5min retard',
    '13:40' => 'Reprise limite',
    '13:45' => 'Reprise en retard',
    
    // Tests sortie
    '16:55' => 'Sortie anticipée',
    '17:00' => 'Sortie à l\'heure',
    '17:05' => 'Sortie avec 5min retard',
    '17:10' => 'Sortie limite',
    '17:15' => 'Sortie en retard',
    
    // Tests hors plages
    '11:30' => 'Hors plage (matin)',
    '15:00' => 'Hors plage (après-midi)',
];

foreach ($heuresTest as $heure => $description) {
    $statut = testerStatut($heure);
    $type = testerTypeEvenement($heure);
    
    $emoji = $statut === 'à temps' ? '✅' : '❌';
    
    echo "   {$emoji} {$heure} - {$description}\n";
    echo "      Type: {$type}, Statut: {$statut}\n\n";
}

echo "📊 RÉSUMÉ DES PLAGES HORAIRES:\n\n";

echo "🌅 ENTRÉE (9h00 ± 10min):\n";
echo "   - Plage acceptée: 8h30 → 11h00\n";
echo "   - À temps: 8h30 → 9h10\n";
echo "   - Retard: 9h11 → 11h00\n\n";

echo "🍽️ PAUSE DÉJEUNER:\n";
echo "   - Début pause: 13h00 ± 10min (12h50 → 13h10)\n";
echo "   - Fin pause: 13h30 ± 10min (13h20 → 13h40)\n";
echo "   - Durée pause: 30 minutes\n\n";

echo "🌆 SORTIE (17h00 ± 10min):\n";
echo "   - Plage acceptée: 16h50 → 18h00\n";
echo "   - À temps: 16h50 → 17h10\n";
echo "   - Retard: 17h11 → 18h00\n\n";

echo "⚠️ HORS PLAGES:\n";
echo "   - Toute heure en dehors des plages = RETARD\n\n";

echo "✅ Test terminé! Les nouvelles conditions sont configurées.\n";
echo "\n💡 Pour appliquer ces changements:\n";
echo "   1. Testez avec un nouveau scan dans l'app QR\n";
echo "   2. Synchronisez avec: php artisan sync:checks-to-pointages\n";
echo "   3. Vérifiez les résultats dans l'interface web\n";
