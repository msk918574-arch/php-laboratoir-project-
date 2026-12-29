@extends('layouts.app')

@section('title', 'Patients')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Patients</h1>
        <a href="{{ route('patients.create') }}" class="btn btn-primary">+ Nouveau patient</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nom complet</th>
                        <th>Date de naissance</th>
                        <th>Sexe</th>
                        <th>Telephone</th>
                        <th>Email</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                        <tr>
                            <td>{{ $patient->id_patient }}</td>
                            <td class="fw-semibold">{{ $patient->nom }} {{ $patient->prenom }}</td>
                            <td>{{ $patient->date_naissance }}</td>
                            <td>{{ $patient->sexe }}</td>
                            <td>{{ $patient->telephone }}</td>
                            <td>{{ $patient->email ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('patients.edit', $patient->id_patient) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form action="{{ route('patients.destroy', $patient->id_patient) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Aucun patient enregistre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection