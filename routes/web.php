<?php

use App\Http\Controllers\AnalyseController;
use App\Http\Controllers\DemandeAnalyseController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrelevementController;
use App\Http\Controllers\ResultatController;
use App\Models\DemandeAnalyse;
use App\Models\Facture;
use App\Models\Medecin;
use App\Models\Patient;
use Illuminate\Support\Facades\Route;

// Tableau de bord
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

// CRUD Patients
Route::resource('patients', PatientController::class)->except(['show']);

// CRUD Medecins
Route::resource('medecins', MedecinController::class)->except(['show']);

// CRUD Analyses
Route::resource('analyses', AnalyseController::class)->except(['show']);

// CRUD Demandes d'analyses (+ page details)
Route::resource('demandes', DemandeAnalyseController::class);

// CRUD Prelevements
Route::resource('prelevements', PrelevementController::class)->except(['show']);

// CRUD Resultats
Route::resource('resultats', ResultatController::class)->except(['show']);

// Factures & Paiements
Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
Route::get('/factures/{id}', [FactureController::class, 'show'])->name('factures.show');
Route::post('/factures/{id}/paiements', [FactureController::class, 'storePaiement'])->name('factures.paiements.store');
Route::delete('/paiements/{id}', [FactureController::class, 'destroyPaiement'])->name('paiements.destroy');