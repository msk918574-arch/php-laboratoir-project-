@extends('layouts.app')

@section('title', 'Medecins')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Medecins</h1>
        <a href="{{ route('medecins.create') }}" class="btn btn-primary">+ Nouveau medecin</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nom complet</th>
                        <th>Specialite</th>
                        <th>Telephone</th>
                        <th>Email</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medecins as $medecin)
                        <tr>
                            <td>{{ $medecin->id_medecin }}</td>
                            <td class="fw-semibold">Dr. {{ $medecin->nom }} {{ $medecin->prenom }}</td>
                            <td>{{ $medecin->specialite }}</td>
                            <td>{{ $medecin->telephone }}</td>
                            <td>{{ $medecin->email ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('medecins.edit', $medecin->id_medecin) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form action="{{ route('medecins.destroy', $medecin->id_medecin) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Aucun medecin enregistre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection