<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Utilisateur;
use App\Models\Rapport;
use App\Models\Absence;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RapportController extends Controller
{
    // Page d'accueil des rapports
    public function index(Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', now()->endOfMonth()->toDateString());

        // 🔹 Récupère tous les employés (sauf 'gate')
        $employeesFromUsers = User::where('role', '!=', 'gate')->get();
        $existingEmails = $employeesFromUsers->pluck('email')->toArray();
        $responsablesRh = Utilisateur::where('role', 'responsable_rh')
            ->whereNotIn('email', $existingEmails)
            ->get();

        $allEmployees = $employeesFromUsers->merge($responsablesRh);

        // 🔹 Récupère tous les pointages (fusionnés)
        $pointages = collect();

        foreach ($allEmployees as $emp) {
            $identifier = $emp->id_user ?? $emp->id;

            $userPointages = Rapport::where('employe_id', $identifier)
                ->whereBetween('horaire', [$dateDebut, $dateFin])
                ->get()
                ->map(function ($p) use ($emp) {
                    $p->nom = $emp->nom ?? $emp->first_name ?? $emp->email;
                    $p->prenom = $emp->prenom ?? $emp->last_name ?? '';
                    $p->email = $emp->email;
                    $p->role = $emp->role;
                    return $p;
                });

            $pointages = $pointages->concat($userPointages);
        }

        $pointages = $pointages->sortByDesc('horaire');

        return view('rapports.index', compact('pointages', 'allEmployees', 'dateDebut', 'dateFin'));
    }

    // Rapport de présence global
    public function attendance(Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', now()->endOfMonth()->toDateString());

        $pointages = collect();

        // 🔹 Pointages de `utilisateurs`
        $pointagesFromUtilisateurs = Rapport::join('utilisateurs', 'rapports.employe_id', '=', 'utilisateurs.id_user')
            ->select(
                'utilisateurs.nom',
                'utilisateurs.prenom',
                'utilisateurs.email',
                'rapports.*'
            )
            ->whereBetween('horaire', [$dateDebut, $dateFin])
            ->orderBy('horaire', 'desc')
            ->get();

        $pointages = $pointages->concat($pointagesFromUtilisateurs);

        // 🔹 Pointages de `users`
        $pointagesFromUsers = Rapport::join('users', 'rapports.employe_id', '=', 'users.id')
            ->select(
                DB::raw("COALESCE(users.first_name, users.name) as nom"),
                'users.last_name as prenom',
                'users.email',
                'rapports.*'
            )
            ->whereBetween('horaire', [$dateDebut, $dateFin])
            ->orderBy('horaire', 'desc')
            ->get();

        $pointages = $pointages->concat($pointagesFromUsers);
        $pointages = $pointages->sortByDesc('horaire');

        return view('rapports.attendance', compact('pointages', 'dateDebut', 'dateFin'));
    }

    // Rapport individuel d'un employé
    public function employee($id, Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', now()->endOfMonth()->toDateString());

        // 🔹 Cherche d'abord dans `users` par UUID
        $user = User::where('id', $id)->first();

        if ($user) {
            $utilisateur = (object) [
                'id_user' => $user->id,
                'nom' => $user->first_name ?? $user->name,
                'prenom' => $user->last_name ?? '',
                'email' => $user->email,
                'role' => $user->role,
            ];
            $identifier = $user->id;
        } else {
            // 🔹 Sinon, cherche dans `utilisateurs`
            $utilisateur = Utilisateur::where('id_user', $id)->first();

            if (!$utilisateur) {
                abort(404, 'Employé non trouvé');
            }

            $identifier = $utilisateur->id_user;
        }

        // 🔹 Pointages → utilise `Rapport`
        $pointages = Rapport::where('employe_id', $identifier)
            ->whereBetween('horaire', [$dateDebut, $dateFin])
            ->orderBy('horaire', 'desc')
            ->get();

        // 🔹 Absences
        $absences = Absence::where('id_user', $identifier)
            ->whereBetween('date_absence', [$dateDebut, $dateFin])
            ->orderBy('date_absence', 'desc')
            ->get();

        return view('rapports.employee', compact('utilisateur', 'pointages', 'absences', 'dateDebut', 'dateFin'));
    }
}