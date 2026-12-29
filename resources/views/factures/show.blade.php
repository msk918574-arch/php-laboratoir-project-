@extends('layouts.app')

@section('title', 'Facture #' . $facture->id_facture)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Facture #{{ $facture->id_facture }}</h1>
        <a href="{{ route('factures.index') }}" class="btn btn-outline-primary btn-sm">Retour aux factures</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Patient</div>
                    <div class="fw-bold">{{ $facture->demande->patient->nom }} {{ $facture->demande->patient->prenom }}</div>
                    <div class="small text-muted">Demande #{{ $facture->id_demande }} du {{ $facture->date_facture }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total / Paye / Reste</div>
                    <div class="fw-bold">{{ number_format($facture->montant_total, 2, ',', ' ') }} DH</div>
                    <div class="small">Paye : <span class="text-success fw-semibold">{{ number_format($totalPaye, 2, ',', ' ') }} DH</span> | Reste : <span class="text-danger fw-semibold">{{ number_format($reste, 2, ',', ' ') }} DH</span></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Statut paiement</div>
                    @if($facture->statut_paiement === 'Payee')
                        <span class="badge bg-success fs-6 mt-1">Payee</span>
                    @elseif($facture->statut_paiement === 'Partielle')
                        <span class="badge bg-warning text-dark fs-6 mt-1">Partielle</span>
                    @else
                        <span class="badge bg-danger fs-6 mt-1">Non payee</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Analyses facturees</div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>Analyse</th><th class="text-end">Prix</th></tr>
                        </thead>
                        <tbody>
                            @foreach($facture->demande->details as $d)
                                <tr>
                                    <td>{{ $d->analyse->libelle }}</td>
                                    <td class="text-end">{{ number_format($d->analyse->prix, 2, ',', ' ') }} DH</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Historique des paiements</div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>Date</th><th>Mode</th><th>Montant</th><th class="text-end">Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse($facture->paiements as $paiement)
                                <tr>
                                    <td>{{ $paiement->date_paiement }}</td>
                                    <td>{{ $paiement->mode_paiement }}</td>
                                    <td class="fw-semibold">{{ number_format($paiement->montant, 2, ',', ' ') }} DH</td>
                                    <td class="text-end">
                                        <form action="{{ route('paiements.destroy', $paiement->id_paiement) }}" method="POST" onsubmit="return confirmDelete()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Aucun paiement enregistre.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Enregistrer un paiement</div>
                <div class="card-body">
                    <form action="{{ route('factures.paiements.store', $facture->id_facture) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Montant (DH) *</label>
                            <input type="number" step="0.01" min="0.01" name="montant" value="{{ old('montant', $reste > 0 ? $reste : '') }}" class="form-control @error('montant') is-invalid @enderror" required>
                            @error('montant')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date de paiement *</label>
                            <input type="date" name="date_paiement" value="{{ old('date_paiement', date('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mode de paiement *</label>
                            <select name="mode_paiement" class="form-select" required>
                                @foreach(['Especes', 'Carte bancaire', 'Cheque', 'Virement'] as $mode)
                                    <option value="{{ $mode }}" {{ old('mode_paiement') === $mode ? 'selected' : '' }}>{{ $mode }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Ajouter le paiement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection