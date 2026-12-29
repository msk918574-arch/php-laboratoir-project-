@extends('layouts.app')

@section('title', 'Resultats d\'analyses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Resultats</h1>
        <a href="{{ route('resultats.create') }}" class="btn btn-primary">+ Saisir un resultat</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Analyse</th>
                        <th>Valeur</th>
                        <th>Reference</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resultats as $r)
                        <tr>
                            <td>{{ $r->id_resultat }}</td>
                            <td>{{ $r->detailDemande->demande->patient->nom }} {{ $r->detailDemande->demande->patient->prenom }}</td>
                            <td>{{ $r->detailDemande->analyse->libelle }}</td>
                            <td class="fw-semibold">{{ $r->valeur }} {{ $r->unite }}</td>
                            <td>{{ $r->valeur_reference ?? '-' }}</td>
                            <td>{{ $r->date_resultat }}</td>
                            <td class="text-end">
                                <a href="{{ route('resultats.edit', $r->id_resultat) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form action="{{ route('resultats.destroy', $r->id_resultat) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Aucun resultat enregistre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection