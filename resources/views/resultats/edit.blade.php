@extends('layouts.app')

@section('title', 'Modifier un resultat')

@section('content')
    <h1 class="h3 fw-bold mb-3">Modifier le resultat #{{ $resultat->id_resultat }}</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('resultats.update', $resultat->id_resultat) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Analyse / Patient *</label>
                        <select name="id_detail" class="form-select" required>
                            @foreach($details as $d)
                                <option value="{{ $d->id_detail }}" {{ old('id_detail', $resultat->id_detail) == $d->id_detail ? 'selected' : '' }}>
                                    Demande #{{ $d->id_demande }} - {{ $d->demande->patient->nom }} {{ $d->demande->patient->prenom }} ({{ $d->analyse->libelle }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date et heure *</label>
                        <input type="datetime-local" name="date_resultat" value="{{ old('date_resultat', date('Y-m-d\TH:i', strtotime($resultat->date_resultat))) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valeur mesuree *</label>
                        <input type="text" name="valeur" value="{{ old('valeur', $resultat->valeur) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Unite</label>
                        <input type="text" name="unite" value="{{ old('unite', $resultat->unite) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valeur de reference</label>
                        <input type="text" name="valeur_reference" value="{{ old('valeur_reference', $resultat->valeur_reference) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Observation</label>
                        <textarea name="observation" rows="3" class="form-control">{{ old('observation', $resultat->observation) }}</textarea>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                    <a href="{{ route('resultats.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection