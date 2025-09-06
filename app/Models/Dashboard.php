<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    protected $table = 'dashboards';
    protected $primaryKey = 'id_dashboard';
    protected $fillable = [
        'id_user', 'date_jour', 'start_time', 'duree_pause'
    ];

    public function responsableRh()
    {
        return $this->belongsTo(ResponsableRH::class, 'id_user');
    }
}
