<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    protected $table = 'medecins';
    protected $primaryKey = 'id_medecin';

    protected $fillable = [
        'nom',
        'prenom',
        'specialite',
        'telephone',
        'email',
    ];

    public function demandesAnalyses()
    {
        return $this->hasMany(DemandeAnalyse::class, 'id_medecin', 'id_medecin');
    }
}