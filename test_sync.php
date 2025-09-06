<?php

/**
 * Script de test pour vérifier la synchronisation
 * Exécuter avec: php test_sync.php
 */

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔍 Test de la synchronisation checks → pointages\n\n";

try {
    // Vérifier les tables
    echo "📊 Vérification des tables:\n";
    
    $usersCount = DB::table('users')->count();
    echo "   - Table users: {$usersCount} enregistrements\n";
    
    $checksCount = DB::table('checks')->count();
    echo "   - Table checks: {$checksCount} enregistrements\n";
    
    $utilisateursCount = DB::table('utilisateurs')->count();
    echo "   - Table utilisateurs: {$utilisateursCount} enregistrements\n";
    
    $pointagesCount = DB::table('pointages')->count();
    echo "   - Table pointages: {$pointagesCount} enregistrements\n\n";

    // Afficher quelques exemples de checks
    echo "📋 Derniers checks:\n";
    $recentChecks = DB::table('checks')
        ->join('users', 'checks.user_id', '=', 'users.id')
        ->select('checks.*', 'users.name', 'users.email', 'users.role')
        ->orderBy('checks.scan_time', 'desc')
        ->limit(5)
        ->get();

    foreach ($recentChecks as $check) {
        echo "   - ID: {$check->id}, User: {$check->name} ({$check->email}), Role: {$check->role}, Time: {$check->scan_time}\n";
    }

    echo "\n📋 Derniers pointages:\n";
    $recentPointages = DB::table('pointages')
        ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
        ->select('pointages.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
        ->orderBy('pointages.horaire', 'desc')
        ->limit(5)
        ->get();

    foreach ($recentPointages as $pointage) {
        echo "   - ID: {$pointage->id_pointage}, User: {$pointage->prenom} {$pointage->nom}, Type: {$pointage->type_evenement}, Time: {$pointage->horaire}\n";
    }

    echo "\n✅ Test terminé avec succès!\n";

} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
