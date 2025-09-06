<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Departement;
use App\Models\Utilisateur;
use App\Models\Employe;

class DepartementController extends Controller
{
    /**
     * Afficher la liste des departements
     */
    public function index()
    {
        // Recuperer tous les departements avec leurs managers et statistiques
        $departements = DB::table('departements')
            ->leftJoin('utilisateurs', 'departements.id_user_manager', '=', 'utilisateurs.id_user')
            ->select(
                'departements.*',
                'utilisateurs.nom as manager_nom',
                'utilisateurs.prenom as manager_prenom',
                'utilisateurs.email as manager_email'
            )
            ->get();

        // Ajouter les statistiques pour chaque departement
        foreach ($departements as $departement) {
            // Compter les employes du departement
            $departement->nb_employes = DB::table('utilisateurs')
                ->where('id_departement', $departement->id_departement)
                ->count();

            // Statistiques de presence aujourd'hui
            $today = now()->toDateString();
            $departement->presents_today = DB::table('pointages')
                ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
                ->where('utilisateurs.id_departement', $departement->id_departement)
                ->whereDate('pointages.horaire', $today)
                ->where('pointages.type_evenement', 'entree')
                ->distinct('pointages.id_user')
                ->count();

            $departement->absents_today = $departement->nb_employes - $departement->presents_today;
        }

        // Statistiques generales
        $stats = [
            'total_departements' => $departements->count(),
            'total_employes' => DB::table('utilisateurs')->count(),
            'departements_avec_manager' => $departements->where('id_user_manager', '!=', null)->count(),
            'moyenne_employes_par_dept' => $departements->count() > 0 ?
                round(DB::table('utilisateurs')->count() / $departements->count(), 1) : 0,
        ];

        // Liste des utilisateurs pour les managers
        $utilisateurs = DB::table('utilisateurs')
            ->select('id_user', 'nom', 'prenom', 'email')
            ->orderBy('nom')
            ->get();

        return view('departments.index', compact('departements', 'stats', 'utilisateurs'));
    }

    /**
     * Afficher le formulaire de creation
     */
    public function create()
    {
        $utilisateurs = DB::table('utilisateurs')
            ->select('id_user', 'nom', 'prenom', 'email')
            ->orderBy('nom')
            ->get();

        return view('departments.create', compact('utilisateurs'));
    }

    /**
     * Enregistrer un nouveau departement
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:50|unique:departements,nom',
            'id_user_manager' => 'nullable|exists:utilisateurs,id_user',
        ]);

        $departement = Departement::create([
            'nom' => $request->nom,
            'id_user_manager' => $request->id_user_manager,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Departement cree avec succes',
            'departement' => $departement
        ]);
    }

    /**
     * Afficher les details d'un departement
     */
    public function show($id)
    {
        $departement = DB::table('departements')
            ->leftJoin('utilisateurs as manager', 'departements.id_user_manager', '=', 'manager.id_user')
            ->select(
                'departements.*',
                'manager.nom as manager_nom',
                'manager.prenom as manager_prenom',
                'manager.email as manager_email'
            )
            ->where('departements.id_departement', $id)
            ->first();

        if (!$departement) {
            abort(404, 'Departement non trouve');
        }

        // Employes du departement
        $employes = DB::table('utilisateurs')
            ->where('id_departement', $id)
            ->orderBy('nom')
            ->get();

        // Statistiques du departement
        $stats = [
            'total_employes' => $employes->count(),
            'presents_today' => DB::table('pointages')
                ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
                ->where('utilisateurs.id_departement', $id)
                ->whereDate('pointages.horaire', now()->toDateString())
                ->where('pointages.type_evenement', 'entree')
                ->distinct('pointages.id_user')
                ->count(),
            'absences_mois' => DB::table('absences')
                ->join('utilisateurs', 'absences.id_user', '=', 'utilisateurs.id_user')
                ->where('utilisateurs.id_departement', $id)
                ->whereMonth('absences.date_absence', now()->month)
                ->whereYear('absences.date_absence', now()->year)
                ->count(),
        ];

        return view('departments.show', compact('departement', 'employes', 'stats'));
    }

    /**
     * Afficher le formulaire d'edition
     */
    public function edit($id)
    {
        $departement = Departement::findOrFail($id);

        $utilisateurs = DB::table('utilisateurs')
            ->select('id_user', 'nom', 'prenom', 'email')
            ->orderBy('nom')
            ->get();

        return view('departments.edit', compact('departement', 'utilisateurs'));
    }

    /**
     * Mettre a jour un departement
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:50|unique:departements,nom,' . $id . ',id_departement',
            'id_user_manager' => 'nullable|exists:utilisateurs,id_user',
        ]);

        $departement = Departement::findOrFail($id);
        $departement->update([
            'nom' => $request->nom,
            'id_user_manager' => $request->id_user_manager,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Departement mis a jour avec succes'
        ]);
    }

    /**
     * Supprimer un departement
     */
    public function destroy($id)
    {
        $departement = Departement::findOrFail($id);

        // Verifier s'il y a des employes dans ce departement
        $nbEmployes = DB::table('utilisateurs')
            ->where('id_departement', $id)
            ->count();

        if ($nbEmployes > 0) {
            return response()->json([
                'success' => false,
                'message' => "Impossible de supprimer ce departement car il contient {$nbEmployes} employe(s)"
            ]);
        }

        $departement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Departement supprime avec succes'
        ]);
    }

    /**
     * API: Recuperer les employes sans departement
     */
    public function employesSansDepartement()
    {
        $employes = DB::table('utilisateurs')
            ->whereNull('id_departement')
            ->select('id_user', 'nom', 'prenom', 'email')
            ->orderBy('nom')
            ->get();

        return response()->json($employes);
    }
}
