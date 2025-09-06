<?php

if (!function_exists('getCategoryIcon')) {
    function getCategoryIcon($category) {
        $icons = [
            'general' => 'cog',
            'attendance' => 'clock',
            'absence' => 'calendar-times',
            'notifications' => 'bell',
            'security' => 'shield-alt',
            'reports' => 'chart-bar'
        ];
        return $icons[$category] ?? 'cog';
    }
}

if (!function_exists('getCategoryName')) {
    function getCategoryName($category) {
        $names = [
            'general' => 'Général',
            'attendance' => 'Pointage',
            'absence' => 'Absences',
            'notifications' => 'Notifications',
            'security' => 'Sécurité',
            'reports' => 'Rapports'
        ];
        return $names[$category] ?? ucfirst($category);
    }
}
