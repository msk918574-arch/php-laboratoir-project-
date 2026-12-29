@extends('layouts.app')

@section('title', 'Catalogue des analyses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Analyses</h1>
        <a href="{{ route('analyses.create') }}" class="btn btn-primary">+ Nouvelle analyse</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Libelle</th>
                        <th>Description</th>
                        <th>Prix (DH)</th>
                        <th>Delai</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($analyses as $analyse)
                        <tr>
                            <td>{{ $analyse->id_analyse }}</td>
                            <td class="fw-semibold">{{ $analyse->libelle }}</td>
                            <td>{{ $analyse->description ?? '-' }}</td>
                            <td>{{ number_format($analyse->prix, 2, ',', ' ') }}</td>
                            <td><span class="badge bg-info text-dark">{{ $analyse->delai_resultat }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('analyses.edit', $analyse->id_analyse) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form action="{{ route('analyses.destroy', $analyse->id_analyse) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Aucune analyse enregistree.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection