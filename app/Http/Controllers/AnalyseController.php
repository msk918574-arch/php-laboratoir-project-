<?php

namespace App\Http\Controllers;

use App\Models\Analyse;
use Illuminate\Http\Request;

class AnalyseController extends Controller
{
    public function index()
    {
        $analyses = Analyse::orderByDesc('id_analyse')->get();
        return view('analyses.index', compact('analyses'));
    }

    public function create()
    {
        return view('analyses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle' => 'required|string|max:150',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'delai_resultat' => 'required|string|max:50',
        ]);

        Analyse::create($data);

        return redirect()->route('analyses.index')->with('success', 'Analyse ajoutee avec succes.');
    }

    public function edit($id)
    {
        $analyse = Analyse::findOrFail($id);
        return view('analyses.edit', compact('analyse'));
    }

    public function update(Request $request, $id)
    {
        $analyse = Analyse::findOrFail($id);

        $data = $request->validate([
            'libelle' => 'required|string|max:150',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'delai_resultat' => 'required|string|max:50',
        ]);

        $analyse->update($data);

        return redirect()->route('analyses.index')->with('success', 'Analyse modifiee avec succes.');
    }

    public function destroy($id)
    {
        $analyse = Analyse::findOrFail($id);
        $analyse->delete();

        return redirect()->route('analyses.index')->with('success', 'Analyse supprimee avec succes.');
    }
}