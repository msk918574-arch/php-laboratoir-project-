@extends('layouts.app')

@section('title', 'Prelevements')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Prelevements</h1>
        <a href="{{ route('prelevements.create') }}" class="btn btn-primary">+ Nouveau prelevement</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Analyse</th>
                        <th>Date</th>
                        <th>Type d'echantillon</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prelevements as $p)
                        <tr>
                            <td>{{ $p->id_prelevement }}</td>
                            <td>{{ $p->detailDemande->demande->patient->nom }} {{ $p->detailDemande->demande->patient->prenom }}</td>
                            <td>{{ $p->detailDemande->analyse->libelle }}</td>
                            <td>{{ $p->date_prelevement }}</td>
                            <td>{{ $p->type_echantillon }}</td>
                            <td><span class="badge bg-info text-dark">{{ $p->statut }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('prelevements.edit', $p->id_prelevement) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form action="{{ route('prelevements.destroy', $p->id_prelevement) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Aucun prelevement enregistre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection