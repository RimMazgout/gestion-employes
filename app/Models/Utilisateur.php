<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use Notifiable;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'utilisateurs';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'email',
        'password',
        'role',
        'nom',
        'prenom',
        'tel',
        'age',
        'id_departement',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function pointages()
    {
        return $this->hasMany(Pointage::class, 'id_user', 'id_user');
    }

    public function absences()
    {
        return $this->hasMany(Absence::class, 'id_user', 'id_user');
    }
}