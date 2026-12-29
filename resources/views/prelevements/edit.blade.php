@extends('layouts.app')

@section('title', 'Modifier un prelevement')

@section('content')
    <h1 class="h3 fw-bold mb-3">Modifier le prelevement #{{ $prelevement->id_prelevement }}</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('prelevements.update', $prelevement->id_prelevement) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Detail de demande *</label>
                        <select name="id_detail" class="form-select" required>
                            @foreach($details as $d)
                                <option value="{{ $d->id_detail }}" {{ old('id_detail', $prelevement->id_detail) == $d->id_detail ? 'selected' : '' }}>
                                    Demande #{{ $d->id_demande }} - {{ $d->demande->patient->nom }} {{ $d->demande->patient->prenom }} ({{ $d->analyse->libelle }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date et heure *</label>
                        <input type="datetime-local" name="date_prelevement" value="{{ old('date_prelevement', date('Y-m-d\TH:i', strtotime($prelevement->date_prelevement))) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type d'echantillon *</label>
                        <input type="text" name="type_echantillon" value="{{ old('type_echantillon', $prelevement->type_echantillon) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Statut *</label>
                        <select name="statut" class="form-select" required>
                            @foreach(['Effectue', 'En attente', 'Non conforme'] as $st)
                                <option value="{{ $st }}" {{ old('statut', $prelevement->statut) === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                    <a href="{{ route('prelevements.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection