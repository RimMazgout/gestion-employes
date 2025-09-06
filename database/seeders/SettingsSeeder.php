<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        DB::table('settings')->insert([
            [
                'category' => 'general',
                'name' => 'site_name',
                'value' => 'RH System',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'category' => 'attendance',
                'name' => 'check_in_time',
                'value' => '09:00',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            // Ajoute d'autres paramètres si tu veux
        ]);
    }
}

