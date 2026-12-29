<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::orderByDesc('id_patient')->get();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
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

        Patient::create($data);

        return redirect()->route('patients.index')->with('success', 'Patient ajoute avec succes.');
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'sexe' => 'required|in:M,F',
            'telephone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150|unique:patients,email,' . $patient->id_patient . ',id_patient',
            'adresse' => 'nullable|string|max:255',
        ]);

        $patient->update($data);

        return redirect()->route('patients.index')->with('success', 'Patient modifie avec succes.');
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient supprime avec succes.');
    }
}