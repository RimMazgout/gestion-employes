<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    /**
     * Récupère tous les paramètres par catégorie
     */
    public function getAllSettings()
    {
        return Cache::remember('all_settings', 3600, function () {
            return Setting::active()
                ->orderBy('category')
                ->orderBy('sort_order')
                ->get()
                ->groupBy('category')
                ->map(function ($settings) {
                    return $settings->mapWithKeys(function ($setting) {
                        return [$setting->key => $this->castValue($setting->value, $setting->type)];
                    });
                });
        });
    }

    /**
     * Récupère les paramètres d'une catégorie
     */
    public function getCategorySettings($category)
    {
        return Setting::getByCategory($category);
    }

    /**
     * Met à jour plusieurs paramètres
     */
    public function updateSettings(array $settings)
    {
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
        
        $this->clearCache();
    }

    /**
     * Réinitialise une catégorie aux valeurs par défaut
     */
    public function resetCategory($category)
    {
        $defaults = $this->getDefaultValues($category);
        
        foreach ($defaults as $key => $value) {
            Setting::set($key, $value);
        }
        
        $this->clearCache();
    }

    /**
     * Exporte les paramètres
     */
    public function exportSettings()
    {
        return Setting::active()
            ->get()
            ->map(function ($setting) {
                return [
                    'category' => $setting->category,
                    'key' => $setting->key,
                    'value' => $this->castValue($setting->value, $setting->type),
                    'type' => $setting->type,
                    'label' => $setting->label,
                    'description' => $setting->description
                ];
            });
    }

    /**
     * Importe des paramètres
     */
    public function importSettings(array $settings, $overwrite = false)
    {
        foreach ($settings as $settingData) {
            $existing = Setting::where('key', $settingData['key'])->first();
            
            if ($existing && !$overwrite) {
                continue;
            }
            
            Setting::updateOrCreate(
                ['key' => $settingData['key']],
                [
                    'category' => $settingData['category'],
                    'value' => $settingData['value'],
                    'type' => $settingData['type'],
                    'label' => $settingData['label'],
                    'description' => $settingData['description'] ?? null
                ]
            );
        }
        
        $this->clearCache();
    }

    /**
     * Valide les horaires de travail
     */
    public function validateWorkingHours($startTime, $endTime)
    {
        $start = strtotime($startTime);
        $end = strtotime($endTime);
        
        if ($start >= $end) {
            return false;
        }
        
        // Vérifier que les horaires sont dans une plage raisonnable (ex: 6h00 - 23h00)
        $minTime = strtotime('06:00');
        $maxTime = strtotime('23:00');
        
        return $start >= $minTime && $end <= $maxTime;
    }

    /**
     * Calcule la durée de travail quotidienne
     */
    public function getDailyWorkDuration()
    {
        $start = Setting::get('work_start_time', '08:00');
        $end = Setting::get('work_end_time', '17:00');
        $break = Setting::get('break_duration', 60);
        
        $startTime = strtotime($start);
        $endTime = strtotime($end);
        $workMinutes = ($endTime - $startTime) / 60 - $break;
        
        return $workMinutes;
    }

    /**
     * Récupère les jours ouvrables
     */
    public function getWorkingDays()
    {
        return Setting::get('working_days', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']);
    }

    /**
     * Vérifie si un jour est ouvrable
     */
    public function isWorkingDay($day)
    {
        $workingDays = $this->getWorkingDays();
        return in_array(strtolower($day), $workingDays);
    }

    /**
     * Calcule les heures de travail hebdomadaires
     */
    public function getWeeklyWorkHours()
    {
        $dailyMinutes = $this->getDailyWorkDuration();
        $workingDays = count($this->getWorkingDays());
        
        return ($dailyMinutes * $workingDays) / 60;
    }

    /**
     * Récupère les paramètres de notification
     */
    public function getNotificationSettings()
    {
        return [
            'email_enabled' => Setting::get('email_notifications', true),
            'late_arrivals' => Setting::get('notify_late_arrivals', true),
            'absence_requests' => Setting::get('notify_absence_requests', true),
            'overtime_alerts' => Setting::get('notify_overtime', false),
            'weekly_reports' => Setting::get('weekly_reports', true)
        ];
    }

    /**
     * Valide une demande d'absence selon les paramètres
     */
    public function validateAbsenceRequest($startDate, $endDate, $type)
    {
        $advanceNotice = Setting::get('advance_notice_days', 3);
        $today = now();
        $requestDate = \Carbon\Carbon::parse($startDate);
        
        // Vérifier le préavis
        if ($requestDate->diffInDays($today) < $advanceNotice) {
            return [
                'valid' => false,
                'message' => "Un préavis de {$advanceNotice} jours est requis"
            ];
        }
        
        // Vérifier les limites de congés
        if ($type === 'annual_leave') {
            $annualLimit = Setting::get('annual_leave_days', 30);
            // Ici vous pouvez ajouter la logique pour vérifier les jours déjà pris
        }
        
        return ['valid' => true];
    }

    /**
     * Récupère les paramètres de tolérance
     */
    public function getToleranceSettings()
    {
        return [
            'late_tolerance' => Setting::get('late_tolerance', 15),
            'early_departure_tolerance' => Setting::get('early_departure_tolerance', 10),
            'break_extension_tolerance' => Setting::get('break_extension_tolerance', 5)
        ];
    }

    /**
     * Vide le cache des paramètres
     */
    public function clearCache()
    {
        Cache::forget('all_settings');
        Cache::forget('settings_by_category');
        
        // Vider également les caches individuels
        $keys = Setting::pluck('key');
        foreach ($keys as $key) {
            Cache::forget('setting_' . $key);
        }
    }

    /**
     * Convertit une valeur selon son type
     */
    private function castValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return (bool) $value;
            case 'integer':
                return (int) $value;
            case 'json':
                return json_decode($value, true);
            case 'time':
                return $value;
            default:
                return $value;
        }
    }

    /**
     * Récupère les valeurs par défaut pour une catégorie
     */
    private function getDefaultValues($category)
    {
        $defaults = [
            'general' => [
                'company_name' => 'Mon Entreprise',
                'company_email' => 'contact@monentreprise.com',
                'company_phone' => '+212 5 22 00 00 00',
                'timezone' => 'Africa/Casablanca'
            ],
            'attendance' => [
                'work_start_time' => '08:00',
                'work_end_time' => '17:00',
                'break_duration' => 60,
                'late_tolerance' => 15,
                'overtime_calculation' => true,
                'working_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
            ],
            'absence' => [
                'annual_leave_days' => 30,
                'sick_leave_days' => 10,
                'advance_notice_days' => 3,
                'auto_approve_sick_leave' => false
            ],
            'notifications' => [
                'email_notifications' => true,
                'notify_late_arrivals' => true,
                'notify_absence_requests' => true
            ]
        ];

        return $defaults[$category] ?? [];
    }
}