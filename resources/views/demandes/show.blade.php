@extends('layouts.app')

@section('title', 'Details de la demande #' . $demande->id_demande)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="h3 fw-bold mb-0">Demande #{{ $demande->id_demande }}</h1>
        <div class="d-flex gap-2">
            @if($demande->facture)
                <a href="{{ route('factures.show', $demande->facture->id_facture) }}" class="btn btn-success btn-sm">Voir la facture</a>
            @endif
            <a href="{{ route('demandes.edit', $demande->id_demande) }}" class="btn btn-outline-secondary btn-sm">Modifier</a>
            <a href="{{ route('demandes.index') }}" class="btn btn-outline-primary btn-sm">Retour</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Patient</div>
                    <div class="fw-bold">{{ $demande->patient->nom }} {{ $demande->patient->prenom }}</div>
                    <div class="small text-muted">Tel : {{ $demande->patient->telephone }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Medecin prescripteur</div>
                    <div class="fw-bold">Dr. {{ $demande->medecin->nom }} {{ $demande->medecin->prenom }}</div>
                    <div class="small text-muted">{{ $demande->medecin->specialite }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Date &amp; statut</div>
                    <div class="fw-bold">{{ $demande->date_demande }}</div>
                    <span class="badge bg-primary mt-1">{{ $demande->statut }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Analyses demandees, prelevements et resultats</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Analyse</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Prelevement</th>
                        <th>Resultat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demande->details as $detail)
                        <tr>
                            <td class="fw-semibold">{{ $detail->analyse->libelle }}</td>
                            <td>{{ number_format($detail->analyse->prix, 2, ',', ' ') }} DH</td>
                            <td><span class="badge bg-secondary">{{ $detail->statut }}</span></td>
                            <td>
                                @if($detail->prelevement)
                                    <span class="small">{{ $detail->prelevement->type_echantillon }} ({{ $detail->prelevement->statut }})</span>
                                    <a href="{{ route('prelevements.edit', $detail->prelevement->id_prelevement) }}" class="btn btn-sm btn-link p-0 ms-1">Modifier</a>
                                @else
                                    <a href="{{ route('prelevements.create', ['id_detail' => $detail->id_detail]) }}" class="btn btn-sm btn-outline-primary">+ Prelever</a>
                                @endif
                            </td>
                            <td>
                                @if($detail->resultat)
                                    <span class="fw-semibold">{{ $detail->resultat->valeur }} {{ $detail->resultat->unite }}</span>
                                    <a href="{{ route('resultats.edit', $detail->resultat->id_resultat) }}" class="btn btn-sm btn-link p-0 ms-1">Modifier</a>
                                @else
                                    <a href="{{ route('resultats.create', ['id_detail' => $detail->id_detail]) }}" class="btn btn-sm btn-outline-success">+ Saisir resultat</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection