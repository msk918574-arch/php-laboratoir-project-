<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $table = 'factures';
    protected $primaryKey = 'id_facture';

    protected $fillable = [
        'date_facture',
        'montant_total',
        'statut_paiement',
        'id_demande',
    ];

    public function demande()
    {
        return $this->belongsTo(DemandeAnalyse::class, 'id_demande', 'id_demande');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'id_facture', 'id_facture');
    }
}