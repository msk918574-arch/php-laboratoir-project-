@extends('layouts.app')

@section('title', 'Demandes d\'analyses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Demandes d'analyses</h1>
        <a href="{{ route('demandes.create') }}" class="btn btn-primary">+ Nouvelle demande</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Patient</th>
                        <th>Medecin</th>
                        <th>Nb analyses</th>
                        <th>Statut</th>
                        <th>Facture</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($demandes as $demande)
                        <tr>
                            <td>{{ $demande->id_demande }}</td>
                            <td>{{ $demande->date_demande }}</td>
                            <td class="fw-semibold">{{ $demande->patient->nom }} {{ $demande->patient->prenom }}</td>
                            <td>Dr. {{ $demande->medecin->nom }} {{ $demande->medecin->prenom }}</td>
                            <td>{{ $demande->details->count() }}</td>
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
                            <td>
                                @if($demande->facture)
                                    <a href="{{ route('factures.show', $demande->facture->id_facture) }}" class="text-decoration-none">
                                        {{ number_format($demande->facture->montant_total, 2, ',', ' ') }} DH
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('demandes.show', $demande->id_demande) }}" class="btn btn-sm btn-outline-primary">Details</a>
                                <a href="{{ route('demandes.edit', $demande->id_demande) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form action="{{ route('demandes.destroy', $demande->id_demande) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">Aucune demande enregistree.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection