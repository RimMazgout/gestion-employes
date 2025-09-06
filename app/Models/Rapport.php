<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapport extends Model
{
    protected $table = 'rapports';
    protected $primaryKey = 'id_rapport';
    public $incrementing = false; // ❗ Important si id_rapport n'est pas auto-incrémenté
    protected $keyType = 'string'; // Si id_rapport est un UUID

    protected $fillable = [
        'employe_id',
        'type_evenement',
        'statut',
        'horaire',
        'id_rapport' // Ajouté si tu veux le remplir manuellement
    ];

    /**
     * Attributs à convertir
     */
    protected $casts = [
        'horaire' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'employe_id' => 'string' // ✅ Force en chaîne (important pour UUID)
    ];

    /**
     * Mutateurs de date (optionnel si $casts est utilisé)
     */
    protected $dates = [
        'horaire',
        'created_at',
        'updated_at'
    ];

    /**
     * Relation avec Utilisateur
     * On suppose que `employe_id` = `id_user` dans `utilisateurs`
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'employe_id', 'id_user');
    }

    /**
     * Relation avec User (si l'employé vient de `users`)
     * Ici, `employe_id` = `id` (UUID) dans `users`
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employe_id', 'id');
    }
}