<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analyse extends Model
{
    protected $table = 'analyses';
    protected $primaryKey = 'id_analyse';

    protected $fillable = [
        'libelle',
        'description',
        'prix',
        'delai_resultat',
    ];

    public function detailsDemandes()
    {
        return $this->hasMany(DetailDemande::class, 'id_analyse', 'id_analyse');
    }
}