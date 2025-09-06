<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Utilisateur;
use App\Models\Rapport;
use App\Models\Absence;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $retardLimit = '09:10:00';

        // 🔹 1. Nombre total d'employés (users + utilisateurs, sans doublons)
        $employeesFromUsers = User::where('role', '!=', 'gate')->get();
        $existingEmails = $employeesFromUsers->pluck('email')->toArray();
        $responsablesRh = Utilisateur::where('role', 'responsable_rh')
            ->whereNotIn('email', $existingEmails)
            ->get();

        $totalEmployees = $employeesFromUsers->count() + $responsablesRh->count();

        // 🔹 2. Présents et retards aujourd'hui (1 seule requête)
        $rapportsToday = Rapport::whereDate('horaire', $today)
            ->whereIn('type_evenement', ['entrée', 'sortie'])
            ->get()
            ->groupBy('employe_id');

        $presentIds = $rapportsToday->keys();
        $todayPresent = $presentIds->count();

        $lateIds = $rapportsToday->filter(function ($rapports) use ($retardLimit) {
            return $rapports->contains(function ($r) use ($retardLimit) {
                return $r->type_evenement === 'entrée' && $r->horaire->format('H:i:s') > $retardLimit;
            });
        })->keys();

        $todayLate = $lateIds->count();

        // 🔹 3. Absents : employés sans entrée ni absence
        $absentIds = $employeesFromUsers->filter(function ($user) use ($presentIds, $today) {
            return !$presentIds->contains($user->id);
        })->pluck('id');

        $todayAbsent = $absentIds->count();

        // 🔹 4. Taux de présence
        $attendanceRate = $totalEmployees > 0 ? round(($todayPresent / $totalEmployees) * 100, 1) : 0;

        // 🔹 5. Graphique hebdomadaire (optimisé)
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $rapportsWeek = Rapport::whereBetween('horaire', [$startOfWeek, $endOfWeek])
            ->whereIn('type_evenement', ['entrée'])
            ->get();

        $weeklyAttendance = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $label = $date->format('D');

            $present = $rapportsWeek->where('horaire', '>=', $date->startOfDay())
                ->where('horaire', '<=', $date->endOfDay())
                ->pluck('employe_id')
                ->unique()
                ->count();

            $late = $rapportsWeek->where('horaire', '>=', $date->startOfDay())
                ->where('horaire', '<=', $date->endOfDay())
                ->where('horaire', '>', $date->format('Y-m-d') . ' 09:10:00')
                ->pluck('employe_id')
                ->unique()
                ->count();

            $absent = $totalEmployees - $present;

            $weeklyAttendance[] = [
                'day' => $label,
                'present' => $present,
                'late' => $late,
                'absent' => $absent
            ];
        }

        // 🔹 6. Répartition par département (exemple statique)
        $departmentStats = [
            ['name' => 'RH', 'count' => 3],
            ['name' => 'IT', 'count' => 5],
            ['name' => 'Finance', 'count' => 2],
            ['name' => 'Marketing', 'count' => 4],
        ];

        // 🔹 7. Taux de présence mensuel (optimisé)
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $rapportsMonth = Rapport::whereBetween('horaire', [$startOfMonth, $endOfMonth])
            ->whereIn('type_evenement', ['entrée'])
            ->get();

        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $workingDays = 0;
            $totalPresent = 0;

            for ($d = $start->day; $d <= $end->day; $d++) {
                $day = Carbon::create($month->year, $month->month, $d);
                if ($day->isWeekday()) {
                    $workingDays++;
                    $present = $rapportsMonth->where('horaire', '>=', $day->startOfDay())
                        ->where('horaire', '<=', $day->endOfDay())
                        ->pluck('employe_id')
                        ->unique()
                        ->count();
                    $totalPresent += $present;
                }
            }

            $rate = $workingDays > 0 ? round(($totalPresent / ($workingDays * $totalEmployees)) * 100, 1) : 0;

            $monthlyTrend[] = [
                'month' => $month->format('M'),
                'rate' => $rate
            ];
        }

        // 🔹 8. Activités récentes
        $recentPointages = Rapport::orderBy('horaire', 'desc')->limit(3)->get();

        $recentActivities = $recentPointages->isNotEmpty() ? $recentPointages->map(function ($p) {
            $user = User::find($p->employe_id);
            $userName = $user ? ($user->first_name ?? $user->name) : 'Employé';

            return [
                'user' => $userName,
                'action' => 'Pointage ' . $p->type_evenement,
                'time' => Carbon::parse($p->horaire)->diffForHumans(),
                'status' => $p->statut
            ];
        })->toArray() : [
            [
                'user' => 'Système RH',
                'action' => 'Aucun pointage récent',
                'time' => 'Aujourd’hui',
                'status' => 'normal'
            ]
        ];

        return view('dashboard', compact(
            'totalEmployees',
            'todayPresent',
            'todayAbsent',
            'todayLate',
            'attendanceRate',
            'weeklyAttendance',
            'departmentStats',
            'monthlyTrend',
            'recentActivities'
        ));
    }
}