<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Inertia\Inertia;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formations = Formation::latest()->paginate(15);
        return Inertia::render('Formations/FormationsList', [
            'formations' => $formations,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomFormation' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'durée' => ['required', 'integer'],
            'tarif' => ['required', 'numeric'],
        ]);

        Formation::create($validated);

        return redirect()->route('formations.index')->with('success', 'Formation créée');
    }

    /**
     * Display the specified resource.
     */
    public function show(Formation $formation)
    {
        return Inertia::render('Formations/FormationEdit', [
            'formation' => $formation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Formation $formation)
    {
        $validated = $request->validate([
            'nomFormation' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'durée' => ['required', 'integer'],
            'tarif' => ['required', 'numeric'],
        ]);

        $formation->update($validated);

        return redirect()->route('formations.index')->with('success', 'Formation mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Formation $formation)
    {
        $formation->delete();
        return redirect()->route('formations.index')->with('success', 'Formation supprimée');
    }
}
