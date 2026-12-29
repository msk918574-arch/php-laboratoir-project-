<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Analyse;
use App\Models\DemandeAnalyse;
use App\Models\Facture;
use App\Models\Patient;
use Illuminate\Http\Request;

class LaboApiController extends Controller
{
    public function patients()
    {
        return response()->json(Patient::orderByDesc('id_patient')->get());
    }

    public function showPatient($id)
    {
        $patient = Patient::with('demandesAnalyses')->find($id);
        if (!$patient) {
            return response()->json(['message' => 'Patient introuvable'], 404);
        }
        return response()->json($patient);
    }

    public function storePatient(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'sexe' => 'required|in:M,F',
            'telephone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150|unique:patients,email',
            'adresse' => 'nullable|string|max:255',
        ]);

        $patient = Patient::create($data);
        return response()->json($patient, 201);
    }

    public function deletePatient($id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json(['message' => 'Patient introuvable'], 404);
        }
        $patient->delete();
        return response()->json(['message' => 'Patient supprime']);
    }

    public function analyses()
    {
        return response()->json(Analyse::orderBy('libelle')->get());
    }

    public function demandes()
    {
        return response()->json(
            DemandeAnalyse::with(['patient', 'medecin', 'details.analyse', 'facture'])
                ->orderByDesc('id_demande')
                ->get()
        );
    }

    public function factures()
    {
        return response()->json(
            Facture::with(['demande.patient', 'paiements'])
                ->orderByDesc('id_facture')
                ->get()
        );
    }
}