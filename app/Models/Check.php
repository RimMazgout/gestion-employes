<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Check extends Model
{
    protected $table = 'checks';
    protected $primaryKey = 'id';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';
    
    protected $fillable = [
        'qr_id',
        'user_qr_id',
        'user_scan_id',
        'checkType',
        'scan_time',
    ];

    protected $casts = [
        'scan_time' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur de la table users
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_scan_id');
    }

    /**
     * Event qui se déclenche après la création d'un check
     * pour synchroniser avec la table pointages
     */
    protected static function booted()
    {
        static::created(function ($check) {
            $check->syncToPointages();
        });
    }

    /**
     * Synchronise ce check vers la table pointages
     */
    public function syncToPointages()
    {
        // Récupérer l'utilisateur depuis la table users
        $user = $this->user;
        
        if (!$user) {
            return;
        }

        // Chercher ou créer l'utilisateur correspondant dans la table utilisateurs
        $utilisateur = Utilisateur::where('email', $user->email)->first();
        
        if (!$utilisateur) {
            // Créer automatiquement l'utilisateur dans la table utilisateurs
            $utilisateur = Utilisateur::create([
                'email' => $user->email,
                'password' => $user->password,
                'nom' => $user->last_name ?? 'Nom',
                'prenom' => $user->first_name ?? 'Prénom',
                'role' => 'employe',
                'tel' => null,
                'age' => null,
            ]);
        }

        // Déterminer le type d'événement selon checkType
        $typeEvenement = $this->mapCheckTypeToEvenement($this->checkType);
        
        // Déterminer le statut
        $statut = $this->determinerStatut($this->scan_time);

        // Créer le pointage
        Pointage::create([
            'id_user' => $utilisateur->id_user,
            'type_evenement' => $typeEvenement,
            'horaire' => $this->scan_time,
            'statut' => $statut,
        ]);
    }

    /**
     * Mappe le checkType vers le type d'événement
     */
    private function mapCheckTypeToEvenement($checkType)
    {
        switch (strtolower($checkType)) {
            case 'in':
            case 'entrée':
            case 'entry':
                return 'entrée';
            case 'out':
            case 'sortie':
            case 'exit':
                return 'sortie';
            case 'break_start':
            case 'pause_début':
                return 'pause_début';
            case 'break_end':
            case 'pause_fin':
                return 'pause_fin';
            default:
                // Si pas de type spécifique, déterminer automatiquement
                return $this->determinerTypeEvenementAuto();
        }
    }

    /**
     * Détermine automatiquement le type d'événement selon les nouveaux horaires
     * Entrée: 9h00, Pause: 13h00-13h30, Sortie: 17h00
     */
    private function determinerTypeEvenementAuto()
    {
        $user = $this->user;
        $utilisateur = Utilisateur::where('email', $user->email)->first();

        if (!$utilisateur) {
            return 'entrée'; // Premier scan = entrée
        }

        $heureScan = $this->scan_time->format('H:i');
        $dateScan = $this->scan_time->toDateString();

        // Vérifier les pointages existants de la journée
        $pointagesJour = Pointage::where('id_user', $utilisateur->id_user)
            ->whereDate('horaire', $dateScan)
            ->orderBy('horaire', 'asc')
            ->get();

        // Logique selon l'heure et les pointages existants
        if ($heureScan >= '08:00' && $heureScan <= '11:00') {
            // Plage d'entrée (8h-11h) - toujours entrée
            return 'entrée';
        }

        if ($heureScan >= '12:30' && $heureScan <= '14:00') {
            // Plage pause déjeuner (12h30-14h)
            $aEntree = $pointagesJour->where('type_evenement', 'entrée')->count() > 0;
            $aPauseDebut = $pointagesJour->where('type_evenement', 'pause_début')->count() > 0;

            if (!$aEntree) return 'entrée'; // Pas encore d'entrée
            return $aPauseDebut ? 'pause_fin' : 'pause_début';
        }

        if ($heureScan >= '16:30' && $heureScan <= '18:00') {
            // Plage de sortie (16h30-18h) - toujours sortie
            return 'sortie';
        }

        // Pour les autres heures, logique de basculement
        $dernierPointage = $pointagesJour->last();

        if (!$dernierPointage) {
            return 'entrée'; // Premier pointage de la journée
        }

        switch ($dernierPointage->type_evenement) {
            case 'entrée':
                return 'pause_début'; // Après entrée = pause déjeuner
            case 'pause_début':
                return 'pause_fin'; // Après pause début = pause fin
            case 'pause_fin':
                return 'sortie'; // Après pause fin = sortie
            case 'sortie':
                return 'entrée'; // Après sortie = nouvelle entrée
            default:
                return 'entrée';
        }
    }

    /**
     * Détermine le statut selon les nouveaux horaires
     * Entrée: 9h00, Pause: 13h00-13h30, Sortie: 17h00
     * Tolérance: 10 minutes
     */
    private function determinerStatut($scanTime)
    {
        $heure = $scanTime->format('H:i');
        $tolerance = 10; // 10 minutes de tolérance

        // Horaires de référence
        $heureEntree = '09:00';      // Entrée à 9h
        $heurePauseDebut = '13:00';  // Pause à 13h
        $heurePauseFin = '13:30';    // Reprise à 13h30
        $heureSortie = '17:00';      // Sortie à 17h

        $scan = \Carbon\Carbon::createFromFormat('H:i', $heure);

        // Déterminer selon l'heure de scan
        if ($heure >= '08:30' && $heure <= '11:00') {
            // Plage d'entrée (8h30-11h)
            $limite = \Carbon\Carbon::createFromFormat('H:i', $heureEntree)->addMinutes($tolerance); // 9h10
            return $scan->lte($limite) ? 'à temps' : 'retard';
        }

        if ($heure >= '12:50' && $heure <= '13:40') {
            // Plage pause déjeuner début (12h50-13h40)
            $limite = \Carbon\Carbon::createFromFormat('H:i', $heurePauseDebut)->addMinutes($tolerance); // 13h10
            return $scan->lte($limite) ? 'à temps' : 'retard';
        }

        if ($heure >= '13:20' && $heure <= '14:00') {
            // Plage reprise après pause (13h20-14h00)
            $limite = \Carbon\Carbon::createFromFormat('H:i', $heurePauseFin)->addMinutes($tolerance); // 13h40
            return $scan->lte($limite) ? 'à temps' : 'retard';
        }

        if ($heure >= '16:50' && $heure <= '18:00') {
            // Plage de sortie (16h50-18h)
            $limite = \Carbon\Carbon::createFromFormat('H:i', $heureSortie)->addMinutes($tolerance); // 17h10
            return $scan->lte($limite) ? 'à temps' : 'retard';
        }

        // Pour les autres heures, considérer comme retard
        return 'retard';
    }

    /**
     * Extrait le prénom du nom complet
     */
    private function extractFirstName($fullName)
    {
        $parts = explode(' ', trim($fullName));
        return $parts[0] ?? 'Prénom';
    }

    /**
     * Extrait le nom de famille du nom complet
     */
    private function extractLastName($fullName)
    {
        $parts = explode(' ', trim($fullName));
        return count($parts) > 1 ? end($parts) : 'Nom';
    }
}
