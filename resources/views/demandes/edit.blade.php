@extends('layouts.app')

@section('title', 'Modifier une demande')

@section('content')
    <h1 class="h3 fw-bold mb-3">Modifier la demande #{{ $demande->id_demande }}</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('demandes.update', $demande->id_demande) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Date *</label>
                        <input type="date" name="date_demande" value="{{ old('date_demande', $demande->date_demande) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Patient *</label>
                        <select name="id_patient" class="form-select" required>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id_patient }}" {{ old('id_patient', $demande->id_patient) == $patient->id_patient ? 'selected' : '' }}>
                                    {{ $patient->nom }} {{ $patient->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Medecin *</label>
                        <select name="id_medecin" class="form-select" required>
                            @foreach($medecins as $medecin)
                                <option value="{{ $medecin->id_medecin }}" {{ old('id_medecin', $demande->id_medecin) == $medecin->id_medecin ? 'selected' : '' }}>
                                    Dr. {{ $medecin->nom }} {{ $medecin->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Statut *</label>
                        <select name="statut" class="form-select" required>
                            @foreach(['En attente', 'En cours', 'Terminee', 'Annulee'] as $st)
                                <option value="{{ $st }}" {{ old('statut', $demande->statut) === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                    <a href="{{ route('demandes.show', $demande->id_demande) }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection