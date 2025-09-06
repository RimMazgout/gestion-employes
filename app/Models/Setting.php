<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value']; // ✅ autoriser ces colonnes

    public $timestamps = true; // facultatif, si tu veux gérer created_at / updated_at
}
