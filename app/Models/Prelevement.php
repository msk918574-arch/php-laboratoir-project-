<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prelevement extends Model
{
    protected $table = 'prelevements';
    protected $primaryKey = 'id_prelevement';

    protected $fillable = [
        'date_prelevement',
        'type_echantillon',
        'statut',
        'id_detail',
    ];

    public function detailDemande()
    {
        return $this->belongsTo(DetailDemande::class, 'id_detail', 'id_detail');
    }
}