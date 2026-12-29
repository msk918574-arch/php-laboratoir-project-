<?php

use App\Models\DemandeAnalyse;
use App\Models\Facture;
use App\Models\Medecin;
use App\Models\Patient;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $stats = [
        'patients' => Patient::count(),
        'medecins' => Medecin::count(),
        'demandes' => DemandeAnalyse::count(),
        'factures' => Facture::count(),
    ];

    $dernieresDemandes = DemandeAnalyse::with(['patient', 'medecin'])
        ->orderByDesc('id_demande')
        ->limit(5)
        ->get();

    return view('dashboard', compact('stats', 'dernieresDemandes'));
})->name('dashboard');