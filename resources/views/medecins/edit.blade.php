@extends('layouts.app')

@section('title', 'Modifier un medecin')

@section('content')
    <h1 class="h3 fw-bold mb-3">Modifier le medecin #{{ $medecin->id_medecin }}</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('medecins.update', $medecin->id_medecin) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="nom" value="{{ old('nom', $medecin->nom) }}" class="form-control @error('nom') is-invalid @enderror" required>
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prenom *</label>
                        <input type="text" name="prenom" value="{{ old('prenom', $medecin->prenom) }}" class="form-control @error('prenom') is-invalid @enderror" required>
                        @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Specialite *</label>
                        <input type="text" name="specialite" value="{{ old('specialite', $medecin->specialite) }}" class="form-control @error('specialite') is-invalid @enderror" required>
                        @error('specialite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Telephone *</label>
                        <input type="text" name="telephone" value="{{ old('telephone', $medecin->telephone) }}" class="form-control @error('telephone') is-invalid @enderror" required>
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $medecin->email) }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                    <a href="{{ route('medecins.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection