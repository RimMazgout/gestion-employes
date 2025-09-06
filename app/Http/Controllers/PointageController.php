<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pointage;
use App\Models\User;
use App\Models\Utilisateur;
use App\Models\Check;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class PointageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // Vérifier d'abord si la table checks existe et a des données
            $checksCount = DB::table('checks')->count();

            // Essayer de vérifier la table pointages de manière sécurisée
            $pointagesCount = 0;
            $pointagesTableExists = false;

            try {
                $pointagesCount = DB::table('pointages')->count();
                $pointagesTableExists = true;
            } catch (\Exception $e) {
                // La table pointages n'existe pas ou n'est pas accessible
                $pointagesTableExists = false;
            }

            // Utiliser directement la table CHECKS si :
            // - La table pointages n'existe pas
            // - Ou si on a des checks mais pas de pointages
            // - Ou si on a plus de checks que de pointages
            $useDirectChecks = !$pointagesTableExists ||
                              ($checksCount > 0 && $pointagesCount == 0) ||
                              ($checksCount > $pointagesCount);

            if ($useDirectChecks && $checksCount > 0) {
                // Utiliser directement la table CHECKS
                $pointages = DB::table('checks')
                    ->join('users', 'checks.user_scan_id', '=', 'users.id')
                    ->select(
                        'checks.id',
                        'checks.scan_time as horaire',
                        'checks.checkType',
                        'users.email',
                        'users.first_name as prenom',
                        'users.last_name as nom',
                        DB::raw("CASE
                            WHEN checks.checkType = 'in' THEN 'entrée'
                            WHEN checks.checkType = 'out' THEN 'sortie'
                            ELSE checks.checkType
                        END as type_evenement"),
                        DB::raw("CASE
                            WHEN TIME(checks.scan_time) <= '09:10:00' AND checks.checkType = 'in' THEN 'à temps'
                            WHEN TIME(checks.scan_time) > '09:10:00' AND checks.checkType = 'in' THEN 'retard'
                            ELSE 'à temps'
                        END as statut")
                    )
                    ->orderBy('checks.scan_time', 'desc')
                    ->paginate(20);

                // Statistiques du jour depuis la table checks
                $today = Carbon::today();
                $stats = [
                    'total_today' => DB::table('checks')->whereDate('scan_time', $today)->count(),
                    'entrees_today' => DB::table('checks')->whereDate('scan_time', $today)
                        ->where('checkType', 'in')->count(),
                    'sorties_today' => DB::table('checks')->whereDate('scan_time', $today)
                        ->where('checkType', 'out')->count(),
                    'retards_today' => DB::table('checks')->whereDate('scan_time', $today)
                        ->where('checkType', 'in')
                        ->whereTime('scan_time', '>', '09:10:00')->count(),
                ];

                $dataSource = 'checks';

            } elseif ($pointagesTableExists && $pointagesCount > 0) {
                // Utiliser la table pointages synchronisée
                $pointages = DB::table('pointages')
                    ->join('utilisateurs', 'pointages.id_user', '=', 'utilisateurs.id_user')
                    ->select('pointages.*', 'utilisateurs.nom', 'utilisateurs.prenom', 'utilisateurs.email')
                    ->orderBy('pointages.horaire', 'desc')
                    ->paginate(20);

                // Statistiques du jour
                $today = Carbon::today();
                $stats = [
                    'total_today' => DB::table('pointages')->whereDate('horaire', $today)->count(),
                    'entrees_today' => DB::table('pointages')->whereDate('horaire', $today)
                        ->where('type_evenement', 'entrée')->count(),
                    'sorties_today' => DB::table('pointages')->whereDate('horaire', $today)
                        ->where('type_evenement', 'sortie')->count(),
                    'retards_today' => DB::table('pointages')->whereDate('horaire', $today)
                        ->where('statut', 'retard')->count(),
                ];

                $dataSource = 'pointages';

            } else {
                // Aucune donnée disponible - créer des données vides
                $pointages = new LengthAwarePaginator(
                    collect([]), // Collection vide
                    0, // Total d'éléments
                    20, // Éléments par page
                    1, // Page actuelle
                    ['path' => request()->url(), 'pageName' => 'page']
                );
                $stats = [
                    'total_today' => 0,
                    'entrees_today' => 0,
                    'sorties_today' => 0,
                    'retards_today' => 0,
                ];
                $dataSource = 'empty';
            }

            

            return view('pointages.index', compact('pointages', 'stats', 'dataSource'));

        } catch (\Exception $e) {
            // En cas d'erreur, rediriger avec un message d'erreur
            return redirect()->back()->with('error', 'Erreur lors du chargement des pointages: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('pointages.create');
}


public function checkIn(Request $request)
{
    $request->validate([
        'id_user' => 'required|integer|exists:users,id',
    ]);

    // Récupérer l'utilisateur depuis la table users (app QR)
    $user = User::find($request->id_user);

    if (!$user) {
        return response()->json([
            'error' => 'Utilisateur non trouvé'
        ], 404);
    }

    // Vérifier si l'utilisateur a le rôle 'user' (employé)
    if ($user->role !== 'user') {
        return response()->json([
            'error' => 'Seuls les employés peuvent pointer'
        ], 403);
    }

    // Chercher ou créer l'utilisateur correspondant dans la table utilisateurs
    $utilisateur = Utilisateur::where('email', $user->email)->first();

    if (!$utilisateur) {
        // Créer automatiquement l'utilisateur dans la table utilisateurs
        $utilisateur = Utilisateur::create([
            'email' => $user->email,
            'password' => $user->password, // Même mot de passe
            'nom' => $user->name ?? 'Nom', // Adapter selon vos champs
            'prenom' => $user->name ?? 'Prénom',
            'role' => 'employe',
            'tel' => null,
            'age' => null,
        ]);
    }

    // Déterminer le type d'événement et le statut
    $typeEvenement = $this->determinerTypeEvenement($utilisateur->id_user);
    $statut = $this->determinerStatut();

    $pointage = Pointage::create([
        'id_user' => $utilisateur->id_user,
        'type_evenement' => $typeEvenement,
        'horaire' => now(),
        'statut' => $statut,
    ]);

    return response()->json([
        'message' => 'Pointage enregistré avec succès',
        'pointage' => $pointage,
        'user' => [
            'nom' => $utilisateur->nom,
            'prenom' => $utilisateur->prenom,
            'type_evenement' => $typeEvenement
        ]
    ]);
}



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Détermine le type d'événement selon le dernier pointage
     */
    private function determinerTypeEvenement($idUser)
    {
        $dernierPointage = Pointage::where('id_user', $idUser)
            ->whereDate('horaire', Carbon::today())
            ->orderBy('horaire', 'desc')
            ->first();

        if (!$dernierPointage) {
            return 'entrée'; // Premier pointage de la journée
        }

        // Logique de basculement
        switch ($dernierPointage->type_evenement) {
            case 'entrée':
                return 'pause_début';
            case 'pause_début':
                return 'pause_fin';
            case 'pause_fin':
                return 'sortie';
            case 'sortie':
                return 'entrée'; // Retour après sortie
            default:
                return 'entrée';
        }
    }

    /**
     * Détermine le statut selon l'heure de pointage
     */
    private function determinerStatut()
    {
        $heureActuelle = Carbon::now()->format('H:i');
        $heureDebutTravail = '08:00'; // À configurer selon vos besoins
        $toleranceRetard = 15; // 15 minutes de tolérance

        $debut = Carbon::createFromFormat('H:i', $heureDebutTravail);
        $limite = $debut->copy()->addMinutes($toleranceRetard);
        $maintenant = Carbon::createFromFormat('H:i', $heureActuelle);

        return $maintenant->lte($limite) ? 'à temps' : 'retard';
    }

    /**
     * Méthode pour checkout (sortie)
     */
    public function checkOut(Request $request)
    {
        $request->validate([
            'id_user' => 'required|integer|exists:users,id',
        ]);

        $user = User::find($request->id_user);
        $utilisateur = Utilisateur::where('email', $user->email)->first();

        if (!$utilisateur) {
            return response()->json([
                'error' => 'Utilisateur non trouvé dans le système'
            ], 404);
        }

        $pointage = Pointage::create([
            'id_user' => $utilisateur->id_user,
            'type_evenement' => 'sortie',
            'horaire' => now(),
            'statut' => 'à temps',
        ]);

        return response()->json([
            'message' => 'Sortie enregistrée avec succès',
            'pointage' => $pointage
        ]);
    }

    /**
     * Affiche l'historique des pointages d'un employé
     */
    public function employeeHistory($employee)
    {
        $pointages = Pointage::where('id_user', $employee)
            ->with('utilisateur')
            ->orderBy('horaire', 'desc')
            ->paginate(20);

        return view('pointages.employee-history', compact('pointages'));
    }

    /**
     * Scanner QR Code - Redirige vers l'application QR externe
     */
    public function scanner()
    {
        // URL de l'application QR externe
        $qrAppUrl = 'https://employee_portal.youmrabti.com/#/login';

        // Optionnel : Ajouter des paramètres à l'URL si nécessaire
        // $qrAppUrl .= '?redirect_to=' . urlencode(route('pointages.index'));

        return redirect()->away($qrAppUrl);
    }

    /**
     * Export des pointages
     */
    public function export()
    {
        // Logique d'export à implémenter
        return response()->json(['message' => 'Export en cours de développement']);
    }

    /**
     * Synchronise manuellement les checks vers pointages
     */
    public function syncChecks(Request $request)
    {
        try {
            // Exécuter la commande de synchronisation
            Artisan::call('sync:checks-to-pointages', [
                '--from-date' => Carbon::today()->toDateString()
            ]);

            $output = Artisan::output();

            // Compter les nouveaux pointages synchronisés
            $newPointages = Pointage::whereDate('created_at', Carbon::today())->count();

            return response()->json([
                'success' => true,
                'message' => "Synchronisation terminée. {$newPointages} pointages traités.",
                'output' => $output
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la synchronisation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gère les notifications de scan depuis l'application QR externe
     * Cette méthode peut être appelée par webhook depuis l'app QR
     */
    public function handleQrScanNotification(Request $request)
    {
        try {
            // Valider les données reçues
            $request->validate([
                'user_scan_id' => 'required|string',
                'scan_time' => 'required|date',
                'check_type' => 'nullable|string',
            ]);

            // Récupérer l'utilisateur depuis la table users
            $user = User::find($request->user_scan_id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé'
                ], 404);
            }

            // Créer un enregistrement dans checks (si vous voulez garder une trace)
            $check = Check::create([
                'user_scan_id' => $request->user_scan_id,
                'scan_time' => $request->scan_time,
                'checkType' => $request->check_type ?? 'in',
            ]);

            // La synchronisation vers pointages se fera automatiquement
            // grâce à l'event dans le modèle Check

            return response()->json([
                'success' => true,
                'message' => 'Scan enregistré avec succès',
                'check_id' => $check->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()
            ], 500);
        }
    }
}
