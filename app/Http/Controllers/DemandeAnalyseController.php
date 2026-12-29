<?php

namespace App\Http\Controllers;

use App\Models\Analyse;
use App\Models\DemandeAnalyse;
use App\Models\DetailDemande;
use App\Models\Facture;
use App\Models\Medecin;
use App\Models\Patient;
use Illuminate\Http\Request;

class DemandeAnalyseController extends Controller
{
    public function index()
    {
        $demandes = DemandeAnalyse::with(['patient', 'medecin', 'details.analyse', 'facture'])
            ->orderByDesc('id_demande')
            ->get();

        return view('demandes.index', compact('demandes'));
    }

    public function create()
    {
        $patients = Patient::orderBy('nom')->get();
        $medecins = Medecin::orderBy('nom')->get();
        $analyses = Analyse::orderBy('libelle')->get();

        return view('demandes.create', compact('patients', 'medecins', 'analyses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date_demande' => 'required|date',
            'statut' => 'required|in:En attente,En cours,Terminee,Annulee',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:medecins,id_medecin',
            'analyses' => 'required|array|min:1',
            'analyses.*' => 'exists:analyses,id_analyse',
        ]);

        $demande = DemandeAnalyse::create([
            'date_demande' => $data['date_demande'],
            'statut' => $data['statut'],
            'id_patient' => $data['id_patient'],
            'id_medecin' => $data['id_medecin'],
        ]);

        $total = 0;
        foreach ($data['analyses'] as $idAnalyse) {
            DetailDemande::create([
                'statut' => 'En attente',
                'id_demande' => $demande->id_demande,
                'id_analyse' => $idAnalyse,
            ]);

            $analyse = Analyse::find($idAnalyse);
            if ($analyse) {
                $total += $analyse->prix;
            }
        }

        // Generation automatique de la facture associee a la demande
        Facture::create([
            'date_facture' => $data['date_demande'],
            'montant_total' => $total,
            'statut_paiement' => 'Non payee',
            'id_demande' => $demande->id_demande,
        ]);

        return redirect()->route('demandes.show', $demande->id_demande)
            ->with('success', 'Demande et facture creees avec succes.');
    }

    public function show($id)
    {
        $demande = DemandeAnalyse::with([
            'patient',
            'medecin',
            'details.analyse',
            'details.prelevement',
            'details.resultat',
            'facture.paiements',
        ])->findOrFail($id);

        return view('demandes.show', compact('demande'));
    }

    public function edit($id)
    {
        $demande = DemandeAnalyse::findOrFail($id);
        $patients = Patient::orderBy('nom')->get();
        $medecins = Medecin::orderBy('nom')->get();

        return view('demandes.edit', compact('demande', 'patients', 'medecins'));
    }

    public function update(Request $request, $id)
    {
        $demande = DemandeAnalyse::findOrFail($id);

        $data = $request->validate([
            'date_demande' => 'required|date',
            'statut' => 'required|in:En attente,En cours,Terminee,Annulee',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:medecins,id_medecin',
        ]);

        $demande->update($data);

        return redirect()->route('demandes.show', $demande->id_demande)
            ->with('success', 'Demande mise a jour avec succes.');
    }

    public function destroy($id)
    {
        $demande = DemandeAnalyse::findOrFail($id);
        $demande->delete();

        return redirect()->route('demandes.index')->with('success', 'Demande supprimee avec succes.');
    }
}