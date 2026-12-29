<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'id_patient';

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'telephone',
        'email',
        'adresse',
    ];

    public function demandesAnalyses()
    {
        return $this->hasMany(DemandeAnalyse::class, 'id_patient', 'id_patient');
    }
}