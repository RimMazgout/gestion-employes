<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Utilisateur;
use App\Models\Rapport;
use Carbon\Carbon;

class EmployeController extends Controller
{
    /**
     * Affiche la liste des employés avec recherche, statistiques et activités récentes
     */
    public function index(Request $request)
    {
        $query = $request->get('search', '');

        // 🔹 Récupère les employés de `users` (sauf 'gate')
        $employeesFromUsers = User::where('role', '!=', 'gate')->get();

        // 🔹 Évite les doublons via email
        $existingEmails = $employeesFromUsers->pluck('email')->toArray();

        // 🔹 Récupère les responsables RH sans doublon
        $responsablesRh = Utilisateur::where('role', 'responsable_rh')
            ->whereNotIn('email', $existingEmails)
            ->get();

        // 🔹 Fusionne les deux listes
        $allEmployees = $employeesFromUsers->merge($responsablesRh);

        // 🔹 Applique la recherche si nécessaire
        if ($query) {
            $allEmployees = $allEmployees->filter(function ($emp) use ($query) {
                $search = strtolower($query);
                return stripos($emp->first_name ?? $emp->nom, $search) !== false ||
                       stripos($emp->last_name ?? $emp->prenom, $search) !== false ||
                       stripos($emp->email, $search) !== false ||
                       stripos($emp->role, $search) !== false;
            });
        }

        // 🔹 Statistiques
        $totalEmployees = $allEmployees->count();
        $responsableCount = $allEmployees->where('role', 'responsable_rh')->count();

        // 🔹 Présents (au moins un pointage aujourd'hui)
        $presentIds = Rapport::whereDate('horaire', Carbon::today())
            ->pluck('employe_id')
            ->unique();
        $activeCount = $allEmployees->whereIn('id', $presentIds)->count();

        // 🔹 Absents (pas de pointage aujourd'hui)
        $leaveCount = $totalEmployees - $activeCount;

        // 🔹 Activités récentes (derniers pointages)
        $recentActivities = Rapport::orderBy('horaire', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($p) {
                $user = User::find($p->employe_id);
                $userName = $user ? ($user->first_name ?? $user->name) : 'Employé';

                return [
                    'user' => $userName,
                    'action' => 'Pointage ' . $p->type_evenement,
                    'time' => Carbon::parse($p->horaire)->diffForHumans(),
                    'status' => $p->statut
                ];
            });

        return view('employees.index', compact(
            'allEmployees',
            'totalEmployees',
            'activeCount',
            'leaveCount',
            'responsableCount',
            'recentActivities'
        ));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Enregistre un nouvel employé
     */
    public function store(Request $request)
    {
        // À implémenter plus tard
        return redirect()->route('employees.index')->with('success', 'Employé créé avec succès');
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit($id)
    {
        // 🔹 Cherche d'abord dans `users`
        $user = User::find($id);
        if ($user) {
            return view('employees.edit', compact('user'));
        }

        // 🔹 Puis dans `utilisateurs`
        $utilisateur = Utilisateur::findOrFail($id);
        return view('employees.edit', compact('utilisateur'));
    }

    /**
     * Met à jour un employé
     */
    public function update(Request $request, $id)
    {
        // À implémenter
        return redirect()->route('employees.index')->with('success', 'Employé mis à jour');
    }

    /**
     * Supprime un employé
     */
    public function destroy($id)
    {
        // 🔹 Ne pas supprimer les responsables RH
        $utilisateur = Utilisateur::find($id);
        if ($utilisateur && $utilisateur->role === 'responsable_rh') {
            return redirect()->back()->with('error', 'Impossible de supprimer un responsable RH.');
        }

        // 🔹 Supprime de `users`
        $deleted = User::destroy($id);

        if ($deleted) {
            return redirect()->route('employees.index')->with('success', 'Employé supprimé avec succès');
        }

        return redirect()->route('employees.index')->with('error', 'Employé non trouvé');
    }
}