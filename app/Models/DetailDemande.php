<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailDemande extends Model
{
    protected $table = 'details_demandes';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'statut',
        'id_demande',
        'id_analyse',
    ];

    public function demande()
    {
        return $this->belongsTo(DemandeAnalyse::class, 'id_demande', 'id_demande');
    }

    public function analyse()
    {
        return $this->belongsTo(Analyse::class, 'id_analyse', 'id_analyse');
    }

    public function prelevement()
    {
        return $this->hasOne(Prelevement::class, 'id_detail', 'id_detail');
    }

    public function resultat()
    {
        return $this->hasOne(Resultat::class, 'id_detail', 'id_detail');
    }
}