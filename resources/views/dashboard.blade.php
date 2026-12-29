@extends('layouts.app')

@section('title', 'Tableau de bord - Gestion Laboratoire')

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold">Tableau de bord</h1>
        <p class="text-muted mb-0">Suivi des patients, demandes d'analyses, prelevements, resultats et facturation.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Patients</div>
                    <div class="fs-3 fw-bold text-primary">{{ $stats['patients'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Medecins</div>
                    <div class="fs-3 fw-bold text-success">{{ $stats['medecins'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Demandes d'analyses</div>
                    <div class="fs-3 fw-bold text-warning">{{ $stats['demandes'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Factures</div>
                    <div class="fs-3 fw-bold text-danger">{{ $stats['factures'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Dernieres demandes d'analyses</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Patient</th>
                        <th>Medecin</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dernieresDemandes as $demande)
                        <tr>
                            <td>{{ $demande->id_demande }}</td>
                            <td>{{ $demande->date_demande }}</td>
                            <td>{{ $demande->patient->nom }} {{ $demande->patient->prenom }}</td>
                            <td>Dr. {{ $demande->medecin->nom }} {{ $demande->medecin->prenom }}</td>
                            <td><span class="badge bg-secondary">{{ $demande->statut }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Aucune demande enregistree.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection