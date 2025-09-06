<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 Vérification des structures de tables\n\n";

try {
    // 1. Structure table users
    echo "📊 Structure table users:\n";
    $usersColumns = DB::select('DESCRIBE users');
    foreach ($usersColumns as $column) {
        echo "   - {$column->Field} ({$column->Type})\n";
    }
    
    echo "\n📊 Structure table checks:\n";
    $checksColumns = DB::select('DESCRIBE checks');
    foreach ($checksColumns as $column) {
        echo "   - {$column->Field} ({$column->Type})\n";
    }
    
    echo "\n📊 Structure table utilisateurs:\n";
    $utilisateursColumns = DB::select('DESCRIBE utilisateurs');
    foreach ($utilisateursColumns as $column) {
        echo "   - {$column->Field} ({$column->Type})\n";
    }
    
    echo "\n📊 Structure table pointages:\n";
    $pointagesColumns = DB::select('DESCRIBE pointages');
    foreach ($pointagesColumns as $column) {
        echo "   - {$column->Field} ({$column->Type})\n";
    }
    
    // 2. Données d'exemple
    echo "\n📋 Exemple de données users:\n";
    $users = DB::table('users')->limit(3)->get();
    foreach ($users as $user) {
        echo "   - ID: {$user->id}, Email: {$user->email}\n";
    }
    
    echo "\n📋 Exemple de données checks:\n";
    $checks = DB::table('checks')->limit(3)->get();
    foreach ($checks as $check) {
        echo "   - ID: {$check->id}, User ID: {$check->user_id}, Scan time: {$check->scan_time}\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
