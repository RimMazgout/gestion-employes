<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Utilisateur;
use App\Models\Pointage;
use App\Models\Absence;

class AbsenceController extends Controller
{
    /**
     * Afficher la liste des absences
     */
    public function index(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        
        // Recuperer les IDs des employes ayant pointe a la date donnee
        $presents = DB::table('pointages')
            ->whereDate('horaire', $date)
            ->where('type_evenement', 'entrée')
            ->pluck('id_user')
            ->unique();

        // Recuperer tous les employes (utilisateurs) sauf ceux qui ont pointe
        $absents = DB::table('utilisateurs')
            ->whereNotIn('id_user', $presents)
            ->get();

        // Charger absences existantes pour cette date
        $absences = DB::table('absences')
            ->join('utilisateurs', 'absences.id_user', '=', 'utilisateurs.id_user')
            ->select('absences.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
            ->whereDate('date_absence', $date)
            ->get();

        // Statistiques
        $stats = [
            'total_employes' => DB::table('utilisateurs')->count(),
            'presents' => $presents->count(),
            'absents_non_justifies' => $absents->count(),
            'absents_justifies' => $absences->count(),
        ];

        return view('absences.index', compact('absents', 'absences', 'date', 'stats'));
    }

    /**
     * Marquer un employe comme absent avec motif
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:utilisateurs,id_user',
            'date_absence' => 'required|date',
            'motif' => 'required|string|max:500',
        ]);

        // Verifier si l'absence existe deja
        $existingAbsence = Absence::where('id_user', $request->id_user)
            ->whereDate('date_absence', $request->date_absence)
            ->first();

        if ($existingAbsence) {
            return response()->json([
                'success' => false,
                'message' => 'Absence deja enregistree pour cette date'
            ]);
        }

        // Creer l'absence
        $absence = Absence::create([
            'id_user' => $request->id_user,
            'date_absence' => $request->date_absence,
            'motif' => $request->motif,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absence enregistree avec succes',
            'absence' => $absence
        ]);
    }

    /**
     * Mettre a jour une absence
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'motif' => 'required|string|max:500',
        ]);

        $absence = Absence::findOrFail($id);
        $absence->update([
            'motif' => $request->motif,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absence mise a jour avec succes'
        ]);
    }

    /**
     * Supprimer une absence
     */
    public function destroy($id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();

        return response()->json([
            'success' => true,
            'message' => 'Absence supprimee avec succes'
        ]);
    }

    /**
     * Obtenir les absences d'un employe
     */
    public function employeeHistory($id_user)
    {
        $utilisateur = Utilisateur::findOrFail($id_user);
        
        $absences = DB::table('absences')
            ->where('id_user', $id_user)
            ->orderBy('date_absence', 'desc')
            ->paginate(20);

        return view('absences.employee-history', compact('utilisateur', 'absences'));
    }

    /**
     * Detecter automatiquement les absences
     */
    public function detecterAbsences(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        
        // Recuperer les employes qui n'ont pas pointe
        $presents = DB::table('pointages')
            ->whereDate('horaire', $date)
            ->where('type_evenement', 'entrée')
            ->pluck('id_user')
            ->unique();

        $absents = DB::table('utilisateurs')
            ->whereNotIn('id_user', $presents)
            ->get();

        $absencesCreees = 0;

        foreach ($absents as $absent) {
            // Verifier si l'absence n'existe pas deja
            $existingAbsence = Absence::where('id_user', $absent->id_user)
                ->whereDate('date_absence', $date)
                ->first();

            if (!$existingAbsence) {
                Absence::create([
                    'id_user' => $absent->id_user,
                    'date_absence' => $date,
                    'motif' => 'Absence non justifiee - Detection automatique',
                ]);
                $absencesCreees++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$absencesCreees} absences detectees et enregistrees",
            'absences_creees' => $absencesCreees
        ]);
    }

    /**
     * Generer un rapport d'absences
     */
    public function rapport(Request $request)
    {
        $dateDebut = $request->get('date_debut', Carbon::now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', Carbon::now()->endOfMonth()->toDateString());

        // Absences par employe
        $absencesParEmploye = DB::table('absences')
            ->join('utilisateurs', 'absences.id_user', '=', 'utilisateurs.id_user')
            ->select('utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email', 
                     DB::raw('COUNT(*) as total_absences'))
            ->whereBetween('date_absence', [$dateDebut, $dateFin])
            ->groupBy('utilisateurs.id_user', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
            ->orderBy('total_absences', 'desc')
            ->get();

        // Absences par jour
        $absencesParJour = DB::table('absences')
            ->select('date_absence', DB::raw('COUNT(*) as total'))
            ->whereBetween('date_absence', [$dateDebut, $dateFin])
            ->groupBy('date_absence')
            ->orderBy('date_absence', 'desc')
            ->get();

        // Statistiques generales
        $stats = [
            'total_absences' => DB::table('absences')
                ->whereBetween('date_absence', [$dateDebut, $dateFin])
                ->count(),
            'employes_avec_absences' => DB::table('absences')
                ->whereBetween('date_absence', [$dateDebut, $dateFin])
                ->distinct('id_user')
                ->count(),
        ];

        return view('absences.rapport', compact('absencesParEmploye', 'absencesParJour', 'stats', 'dateDebut', 'dateFin'));
    }

    /**
     * Exporter les absences en CSV
     */
    public function export(Request $request)
    {
        $dateDebut = $request->get('date_debut', Carbon::now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', Carbon::now()->endOfMonth()->toDateString());

        $absences = DB::table('absences')
            ->join('utilisateurs', 'absences.id_user', '=', 'utilisateurs.id_user')
            ->select('utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email', 
                     'absences.date_absence', 'absences.motif', 'absences.created_at')
            ->whereBetween('date_absence', [$dateDebut, $dateFin])
            ->orderBy('date_absence', 'desc')
            ->get();

        $filename = "absences_{$dateDebut}_to_{$dateFin}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($absences) {
            $file = fopen('php://output', 'w');
            
            // En-tetes CSV
            fputcsv($file, ['Nom', 'Prenom', 'Email', 'Date Absence', 'Motif', 'Date Creation']);
            
            // Donnees
            foreach ($absences as $absence) {
                fputcsv($file, [
                    $absence->nom,
                    $absence->prenom,
                    $absence->email,
                    $absence->date_absence,
                    $absence->motif,
                    $absence->created_at,
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
