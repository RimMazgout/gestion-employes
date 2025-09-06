<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResponsableRH extends Model
{
    protected $table = 'responsable_rh';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $fillable = [
        'id_user',
        'niveau_acces',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }

    public function dashboards()
    {
        return $this->hasMany(Dashboard::class, 'id_user');
    }
}
