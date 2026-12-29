@extends('layouts.app')

@section('title', 'Saisir un resultat')

@section('content')
    <h1 class="h3 fw-bold mb-3">Saisir un resultat</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('resultats.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Analyse / Patient *</label>
                        <select name="id_detail" class="form-select @error('id_detail') is-invalid @enderror" required>
                            <option value="">-- Selectionner --</option>
                            @foreach($details as $d)
                                <option value="{{ $d->id_detail }}" {{ old('id_detail', $selectedDetail) == $d->id_detail ? 'selected' : '' }}>
                                    Demande #{{ $d->id_demande }} - {{ $d->demande->patient->nom }} {{ $d->demande->patient->prenom }} ({{ $d->analyse->libelle }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_detail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date et heure *</label>
                        <input type="datetime-local" name="date_resultat" value="{{ old('date_resultat', date('Y-m-d\TH:i')) }}" class="form-control @error('date_resultat') is-invalid @enderror" required>
                        @error('date_resultat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valeur mesuree *</label>
                        <input type="text" name="valeur" value="{{ old('valeur') }}" class="form-control @error('valeur') is-invalid @enderror" required>
                        @error('valeur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Unite</label>
                        <input type="text" name="unite" value="{{ old('unite') }}" placeholder="ex: g/dL, mg/L" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valeur de reference</label>
                        <input type="text" name="valeur_reference" value="{{ old('valeur_reference') }}" placeholder="ex: 0.70 - 1.10" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Observation</label>
                        <textarea name="observation" rows="3" class="form-control">{{ old('observation') }}</textarea>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('resultats.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection