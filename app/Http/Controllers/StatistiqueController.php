<?php

namespace App\Http\Controllers;

use App\Models\Statistique;
use Inertia\Inertia;
use Illuminate\Http\Request;

class StatistiqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stats = Statistique::latest()->paginate(15);
        return Inertia::render('Statistiques/StatistiquesList', [
            'statistiques' => $stats,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Statistiques/StatistiqueCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_rapport' => ['required', 'string', 'max:50'],
            'periode_debut' => ['required', 'date'],
            'periode_fin' => ['required', 'date', 'after_or_equal:periode_debut'],
            'genere_par_id' => ['nullable', 'integer', 'exists:users,id'],
            'genere_par_nom' => ['nullable', 'string', 'max:200'],
        ]);

        Statistique::create($validated);

        return redirect()->route('statistiques.index')->with('success', 'Rapport créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Statistique $statistique)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Statistique $statistique)
    {
        return Inertia::render('Statistiques/StatistiqueEdit', [
            'statistique' => $statistique,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Statistique $statistique)
    {
        $validated = $request->validate([
            'type_rapport' => ['required', 'string', 'max:50'],
            'periode_debut' => ['required', 'date'],
            'periode_fin' => ['required', 'date', 'after_or_equal:periode_debut'],
            'statut' => ['nullable', 'in:en_cours,termine,archive'],
        ]);

        $statistique->update($validated);

        return redirect()->route('statistiques.index')->with('success', 'Rapport mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Statistique $statistique)
    {
        $statistique->delete();
        return redirect()->route('statistiques.index')->with('success', 'Rapport supprimé');
    }
}
