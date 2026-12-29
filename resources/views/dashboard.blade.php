@extends('layouts.app')

@section('title', 'Tableau de bord - Gestion Laboratoire')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Tableau de bord</h1>
            <p class="text-muted mb-0">Suivi des patients, demandes d'analyses, prelevements, resultats et facturation.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('patients.create') }}" class="btn btn-outline-primary btn-sm">+ Patient</a>
            <a href="{{ route('demandes.create') }}" class="btn btn-primary btn-sm">+ Nouvelle demande</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('patients.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Patients</div>
                        <div class="fs-3 fw-bold text-primary">{{ $stats['patients'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('medecins.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Medecins</div>
                        <div class="fs-3 fw-bold text-success">{{ $stats['medecins'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('demandes.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Demandes d'analyses</div>
                        <div class="fs-3 fw-bold text-warning">{{ $stats['demandes'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('factures.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Factures</div>
                        <div class="fs-3 fw-bold text-danger">{{ $stats['factures'] }}</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Dernieres demandes d'analyses</span>
            <a href="{{ route('demandes.index') }}" class="btn btn-sm btn-link text-decoration-none">Voir tout</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Patient</th>
                        <th>Medecin</th>
                        <th>Statut</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dernieresDemandes as $demande)
                        <tr>
                            <td>{{ $demande->id_demande }}</td>
                            <td>{{ $demande->date_demande }}</td>
                            <td>{{ $demande->patient->nom }} {{ $demande->patient->prenom }}</td>
                            <td>Dr. {{ $demande->medecin->nom }} {{ $demande->medecin->prenom }}</td>
                            <td>
                                @if($demande->statut === 'Terminee')
                                    <span class="badge bg-success">{{ $demande->statut }}</span>
                                @elseif($demande->statut === 'En cours')
                                    <span class="badge bg-warning text-dark">{{ $demande->statut }}</span>
                                @elseif($demande->statut === 'Annulee')
                                    <span class="badge bg-danger">{{ $demande->statut }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $demande->statut }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('demandes.show', $demande->id_demande) }}" class="btn btn-sm btn-outline-primary">Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Aucune demande enregistree.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection