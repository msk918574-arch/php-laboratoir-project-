<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index()
    {
        $medecins = Medecin::orderByDesc('id_medecin')->get();
        return view('medecins.index', compact('medecins'));
    }

    public function create()
    {
        return view('medecins.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'specialite' => 'required|string|max:120',
            'telephone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150|unique:medecins,email',
        ]);

        Medecin::create($data);

        return redirect()->route('medecins.index')->with('success', 'Medecin ajoute avec succes.');
    }

    public function edit($id)
    {
        $medecin = Medecin::findOrFail($id);
        return view('medecins.edit', compact('medecin'));
    }

    public function update(Request $request, $id)
    {
        $medecin = Medecin::findOrFail($id);

        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'specialite' => 'required|string|max:120',
            'telephone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150|unique:medecins,email,' . $medecin->id_medecin . ',id_medecin',
        ]);

        $medecin->update($data);

        return redirect()->route('medecins.index')->with('success', 'Medecin modifie avec succes.');
    }

    public function destroy($id)
    {
        $medecin = Medecin::findOrFail($id);
        $medecin->delete();

        return redirect()->route('medecins.index')->with('success', 'Medecin supprime avec succes.');
    }
}