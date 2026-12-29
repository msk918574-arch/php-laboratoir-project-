<?php

namespace App\Http\Controllers;

use App\Models\DetailDemande;
use App\Models\Resultat;
use Illuminate\Http\Request;

class ResultatController extends Controller
{
    public function index()
    {
        $resultats = Resultat::with(['detailDemande.demande.patient', 'detailDemande.analyse'])
            ->orderByDesc('id_resultat')
            ->get();

        return view('resultats.index', compact('resultats'));
    }

    public function create(Request $request)
    {
        $details = DetailDemande::with(['demande.patient', 'analyse'])
            ->orderByDesc('id_detail')
            ->get();
        $selectedDetail = $request->query('id_detail');

        return view('resultats.create', compact('details', 'selectedDetail'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'valeur' => 'required|string|max:100',
            'unite' => 'nullable|string|max:50',
            'valeur_reference' => 'nullable|string|max:100',
            'date_resultat' => 'required|date',
            'observation' => 'nullable|string',
            'id_detail' => 'required|exists:details_demandes,id_detail',
        ]);

        Resultat::create($data);

        // Mettre a jour automatiquement le statut du detail et de la demande
        $detail = DetailDemande::with('demande.details')->find($data['id_detail']);
        if ($detail) {
            $detail->update(['statut' => 'Termine']);

            $tousTermines = $detail->demande->details->every(function ($d) use ($detail) {
                return $d->id_detail === $detail->id_detail || $d->statut === 'Termine';
            });

            if ($tousTermines) {
                $detail->demande->update(['statut' => 'Terminee']);
            } else {
                $detail->demande->update(['statut' => 'En cours']);
            }
        }

        return redirect()->route('resultats.index')->with('success', 'Resultat enregistre avec succes.');
    }

    public function edit($id)
    {
        $resultat = Resultat::findOrFail($id);
        $details = DetailDemande::with(['demande.patient', 'analyse'])
            ->orderByDesc('id_detail')
            ->get();

        return view('resultats.edit', compact('resultat', 'details'));
    }

    public function update(Request $request, $id)
    {
        $resultat = Resultat::findOrFail($id);

        $data = $request->validate([
            'valeur' => 'required|string|max:100',
            'unite' => 'nullable|string|max:50',
            'valeur_reference' => 'nullable|string|max:100',
            'date_resultat' => 'required|date',
            'observation' => 'nullable|string',
            'id_detail' => 'required|exists:details_demandes,id_detail',
        ]);

        $resultat->update($data);

        return redirect()->route('resultats.index')->with('success', 'Resultat mis a jour avec succes.');
    }

    public function destroy($id)
    {
        $resultat = Resultat::findOrFail($id);
        $resultat->delete();

        return redirect()->route('resultats.index')->with('success', 'Resultat supprime avec succes.');
    }
}