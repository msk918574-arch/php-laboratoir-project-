<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Paiement;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with(['demande.patient', 'paiements'])
            ->orderByDesc('id_facture')
            ->get();

        return view('factures.index', compact('factures'));
    }

    public function show($id)
    {
        $facture = Facture::with(['demande.patient', 'demande.medecin', 'demande.details.analyse', 'paiements'])
            ->findOrFail($id);

        $totalPaye = $facture->paiements->sum('montant');
        $reste = max(0, $facture->montant_total - $totalPaye);

        return view('factures.show', compact('facture', 'totalPaye', 'reste'));
    }

    public function storePaiement(Request $request, $id)
    {
        $facture = Facture::with('paiements')->findOrFail($id);

        $data = $request->validate([
            'montant' => 'required|numeric|min:0.01',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|in:Especes,Carte bancaire,Cheque,Virement',
        ]);

        $data['id_facture'] = $facture->id_facture;
        Paiement::create($data);

        $this->majStatutFacture($facture->fresh('paiements'));

        return redirect()->route('factures.show', $facture->id_facture)
            ->with('success', 'Paiement enregistre avec succes.');
    }

    public function destroyPaiement($idPaiement)
    {
        $paiement = Paiement::findOrFail($idPaiement);
        $idFacture = $paiement->id_facture;
        $paiement->delete();

        $facture = Facture::with('paiements')->findOrFail($idFacture);
        $this->majStatutFacture($facture);

        return redirect()->route('factures.show', $idFacture)
            ->with('success', 'Paiement supprime.');
    }

    private function majStatutFacture(Facture $facture): void
    {
        $totalPaye = $facture->paiements->sum('montant');

        if ($totalPaye <= 0) {
            $statut = 'Non payee';
        } elseif ($totalPaye < $facture->montant_total) {
            $statut = 'Partielle';
        } else {
            $statut = 'Payee';
        }

        $facture->update(['statut_paiement' => $statut]);
    }
}