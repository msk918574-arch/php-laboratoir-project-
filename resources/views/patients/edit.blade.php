@extends('layouts.app')

@section('title', 'Modifier un patient')

@section('content')
    <h1 class="h3 fw-bold mb-3">Modifier le patient #{{ $patient->id_patient }}</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('patients.update', $patient->id_patient) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="nom" value="{{ old('nom', $patient->nom) }}" class="form-control @error('nom') is-invalid @enderror" required>
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prenom *</label>
                        <input type="text" name="prenom" value="{{ old('prenom', $patient->prenom) }}" class="form-control @error('prenom') is-invalid @enderror" required>
                        @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date de naissance *</label>
                        <input type="date" name="date_naissance" value="{{ old('date_naissance', $patient->date_naissance) }}" class="form-control @error('date_naissance') is-invalid @enderror" required>
                        @error('date_naissance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sexe *</label>
                        <select name="sexe" class="form-select @error('sexe') is-invalid @enderror" required>
                            <option value="M" {{ old('sexe', $patient->sexe) === 'M' ? 'selected' : '' }}>Masculin (M)</option>
                            <option value="F" {{ old('sexe', $patient->sexe) === 'F' ? 'selected' : '' }}>Feminin (F)</option>
                        </select>
                        @error('sexe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Telephone *</label>
                        <input type="text" name="telephone" value="{{ old('telephone', $patient->telephone) }}" class="form-control @error('telephone') is-invalid @enderror" required>
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $patient->email) }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Adresse</label>
                        <input type="text" name="adresse" value="{{ old('adresse', $patient->adresse) }}" class="form-control @error('adresse') is-invalid @enderror">
                        @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                    <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection