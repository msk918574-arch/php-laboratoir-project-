<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeAnalyse extends Model
{
    protected $table = 'demandes_analyses';
    protected $primaryKey = 'id_demande';

    protected $fillable = [
        'date_demande',
        'statut',
        'id_patient',
        'id_medecin',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient', 'id_patient');
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class, 'id_medecin', 'id_medecin');
    }

    public function details()
    {
        return $this->hasMany(DetailDemande::class, 'id_demande', 'id_demande');
    }

    public function facture()
    {
        return $this->hasOne(Facture::class, 'id_demande', 'id_demande');
    }
}