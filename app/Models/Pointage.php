<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    protected $table = 'pointages';
    protected $primaryKey = 'id_pointage';
    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'type_evenement',
        'horaire',
        'statut',
    ];

    protected $casts = [
        'horaire' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user', 'id_user');
    }
}
