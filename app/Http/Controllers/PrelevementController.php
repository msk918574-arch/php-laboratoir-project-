<?php

namespace App\Http\Controllers;

use App\Models\DetailDemande;
use App\Models\Prelevement;
use Illuminate\Http\Request;

class PrelevementController extends Controller
{
    public function index()
    {
        $prelevements = Prelevement::with(['detailDemande.demande.patient', 'detailDemande.analyse'])
            ->orderByDesc('id_prelevement')
            ->get();

        return view('prelevements.index', compact('prelevements'));
    }

    public function create(Request $request)
    {
        $details = DetailDemande::with(['demande.patient', 'analyse'])
            ->orderByDesc('id_detail')
            ->get();
        $selectedDetail = $request->query('id_detail');

        return view('prelevements.create', compact('details', 'selectedDetail'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date_prelevement' => 'required|date',
            'type_echantillon' => 'required|string|max:100',
            'statut' => 'required|in:En attente,Effectue,Non conforme',
            'id_detail' => 'required|exists:details_demandes,id_detail',
        ]);

        $prelevement = Prelevement::create($data);

        if ($prelevement->statut === 'Effectue') {
            $detail = DetailDemande::find($data['id_detail']);
            if ($detail && $detail->statut === 'En attente') {
                $detail->update(['statut' => 'Preleve']);
            }
        }

        return redirect()->route('prelevements.index')->with('success', 'Prelevement enregistre avec succes.');
    }

    public function edit($id)
    {
        $prelevement = Prelevement::findOrFail($id);
        $details = DetailDemande::with(['demande.patient', 'analyse'])
            ->orderByDesc('id_detail')
            ->get();

        return view('prelevements.edit', compact('prelevement', 'details'));
    }

    public function update(Request $request, $id)
    {
        $prelevement = Prelevement::findOrFail($id);

        $data = $request->validate([
            'date_prelevement' => 'required|date',
            'type_echantillon' => 'required|string|max:100',
            'statut' => 'required|in:En attente,Effectue,Non conforme',
            'id_detail' => 'required|exists:details_demandes,id_detail',
        ]);

        $prelevement->update($data);

        if ($prelevement->statut === 'Effectue') {
            $detail = DetailDemande::find($data['id_detail']);
            if ($detail && $detail->statut === 'En attente') {
                $detail->update(['statut' => 'Preleve']);
            }
        }

        return redirect()->route('prelevements.index')->with('success', 'Prelevement mis a jour avec succes.');
    }

    public function destroy($id)
    {
        $prelevement = Prelevement::findOrFail($id);
        $prelevement->delete();

        return redirect()->route('prelevements.index')->with('success', 'Prelevement supprime avec succes.');
    }
}