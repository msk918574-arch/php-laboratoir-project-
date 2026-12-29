@extends('layouts.app')

@section('title', 'Factures')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Factures &amp; Paiements</h1>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Patient</th>
                        <th>Demande</th>
                        <th>Montant total</th>
                        <th>Paye</th>
                        <th>Statut</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($factures as $facture)
                        @php $paye = $facture->paiements->sum('montant'); @endphp
                        <tr>
                            <td>{{ $facture->id_facture }}</td>
                            <td>{{ $facture->date_facture }}</td>
                            <td class="fw-semibold">{{ $facture->demande->patient->nom }} {{ $facture->demande->patient->prenom }}</td>
                            <td><a href="{{ route('demandes.show', $facture->id_demande) }}">#{{ $facture->id_demande }}</a></td>
                            <td>{{ number_format($facture->montant_total, 2, ',', ' ') }} DH</td>
                            <td>{{ number_format($paye, 2, ',', ' ') }} DH</td>
                            <td>
                                @if($facture->statut_paiement === 'Payee')
                                    <span class="badge bg-success">Payee</span>
                                @elseif($facture->statut_paiement === 'Partielle')
                                    <span class="badge bg-warning text-dark">Partielle</span>
                                @else
                                    <span class="badge bg-danger">Non payee</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('factures.show', $facture->id_facture) }}" class="btn btn-sm btn-outline-primary">Gerer / Payer</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">Aucune facture enregistree.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection