@extends('layouts.app')

@section('title', 'Nouveau prelevement')

@section('content')
    <h1 class="h3 fw-bold mb-3">Nouveau prelevement</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('prelevements.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Analyse / Patient (Detail de demande) *</label>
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
                        <input type="datetime-local" name="date_prelevement" value="{{ old('date_prelevement', date('Y-m-d\TH:i')) }}" class="form-control @error('date_prelevement') is-invalid @enderror" required>
                        @error('date_prelevement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type d'echantillon *</label>
                        <input type="text" name="type_echantillon" value="{{ old('type_echantillon') }}" placeholder="ex: Sang EDTA, Urine" class="form-control @error('type_echantillon') is-invalid @enderror" required>
                        @error('type_echantillon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Statut *</label>
                        <select name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                            @foreach(['Effectue', 'En attente', 'Non conforme'] as $st)
                                <option value="{{ $st }}" {{ old('statut', 'Effectue') === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('prelevements.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection