@extends('layouts.app')

@section('title', 'Nouvelle demande d\'analyse')

@section('content')
    <h1 class="h3 fw-bold mb-3">Nouvelle demande d'analyse</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('demandes.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Date de la demande *</label>
                        <input type="date" name="date_demande" value="{{ old('date_demande', date('Y-m-d')) }}" class="form-control @error('date_demande') is-invalid @enderror" required>
                        @error('date_demande')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Patient *</label>
                        <select name="id_patient" class="form-select @error('id_patient') is-invalid @enderror" required>
                            <option value="">-- Choisir un patient --</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id_patient }}" {{ old('id_patient') == $patient->id_patient ? 'selected' : '' }}>
                                    {{ $patient->nom }} {{ $patient->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_patient')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Medecin prescripteur *</label>
                        <select name="id_medecin" class="form-select @error('id_medecin') is-invalid @enderror" required>
                            <option value="">-- Choisir un medecin --</option>
                            @foreach($medecins as $medecin)
                                <option value="{{ $medecin->id_medecin }}" {{ old('id_medecin') == $medecin->id_medecin ? 'selected' : '' }}>
                                    Dr. {{ $medecin->nom }} {{ $medecin->prenom }} ({{ $medecin->specialite }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_medecin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Statut *</label>
                        <select name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                            @foreach(['En attente', 'En cours', 'Terminee', 'Annulee'] as $st)
                                <option value="{{ $st }}" {{ old('statut', 'En attente') === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Analyses demandees * <span class="text-muted fw-normal">(la facture est creee automatiquement)</span></label>
                    @error('analyses')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <div class="row g-2">
                        @foreach($analyses as $analyse)
                            <div class="col-md-6">
                                <div class="form-check border rounded p-2 ps-4 bg-light">
                                    <input class="form-check-input analyse-check" type="checkbox"
                                           name="analyses[]"
                                           value="{{ $analyse->id_analyse }}"
                                           data-prix="{{ $analyse->prix }}"
                                           id="analyse_{{ $analyse->id_analyse }}"
                                           {{ is_array(old('analyses')) && in_array($analyse->id_analyse, old('analyses')) ? 'checked' : '' }}>
                                    <label class="form-check-label w-100 d-flex justify-content-between" for="analyse_{{ $analyse->id_analyse }}">
                                        <span>{{ $analyse->libelle }}</span>
                                        <span class="fw-semibold">{{ number_format($analyse->prix, 2, ',', ' ') }} DH</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="alert alert-info py-2 d-flex justify-content-between align-items-center">
                    <span>Montant total estime de la facture :</span>
                    <strong id="totalEstime">0,00 DH</strong>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Creer la demande</button>
                    <a href="{{ route('demandes.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.analyse-check:checked').forEach(cb => {
            total += parseFloat(cb.dataset.prix || 0);
        });
        document.getElementById('totalEstime').textContent = total.toFixed(2).replace('.', ',') + ' DH';
    }
    document.querySelectorAll('.analyse-check').forEach(cb => cb.addEventListener('change', updateTotal));
    updateTotal();
</script>
@endsection