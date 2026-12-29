@extends('layouts.app')

@section('title', 'Modifier une analyse')

@section('content')
    <h1 class="h3 fw-bold mb-3">Modifier l'analyse #{{ $analyse->id_analyse }}</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('analyses.update', $analyse->id_analyse) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Libelle *</label>
                        <input type="text" name="libelle" value="{{ old('libelle', $analyse->libelle) }}" class="form-control @error('libelle') is-invalid @enderror" required>
                        @error('libelle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Prix (DH) *</label>
                        <input type="number" step="0.01" min="0" name="prix" value="{{ old('prix', $analyse->prix) }}" class="form-control @error('prix') is-invalid @enderror" required>
                        @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Delai resultat *</label>
                        <input type="text" name="delai_resultat" value="{{ old('delai_resultat', $analyse->delai_resultat) }}" class="form-control @error('delai_resultat') is-invalid @enderror" required>
                        @error('delai_resultat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $analyse->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                    <a href="{{ route('analyses.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection