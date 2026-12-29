<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resultat extends Model
{
    protected $table = 'resultats';
    protected $primaryKey = 'id_resultat';

    protected $fillable = [
        'valeur',
        'unite',
        'valeur_reference',
        'date_resultat',
        'observation',
        'id_detail',
    ];

    public function detailDemande()
    {
        return $this->belongsTo(DetailDemande::class, 'id_detail', 'id_detail');
    }
}