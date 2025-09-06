<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $table = 'departements';
    protected $primaryKey = 'id_departement';
    protected $fillable = [
        'nom', 'id_user_manager'
    ];

    public function employes()
    {
        return $this->hasMany(Employe::class, 'id_departement');
    }

    public function manager()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user_manager');
    }
}
