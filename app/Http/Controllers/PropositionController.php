<?php

namespace App\Http\Controllers;

use App\Models\Proposition;
use Inertia\Inertia;
use Illuminate\Http\Request;

class PropositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $props = Proposition::latest()->paginate(15);
        return Inertia::render('Propositions/PropositionsList', [
            'propositions' => $props,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Propositions/PropositionCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_action' => ['required', 'in:ajout,modification,suppression'],
            'entite_cible' => ['required', 'string', 'max:50'],
            'donnees_proposees' => ['required', 'json'],
            'propose_par_id' => ['required', 'integer', 'exists:users,id'],
            'propose_par_nom' => ['nullable', 'string', 'max:200'],
            'priorite' => ['nullable', 'in:normale,urgente'],
        ]);

        Proposition::create($validated);

        return redirect()->route('propositions.index')->with('success', 'Proposition créée');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proposition $proposition)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proposition $proposition)
    {
        return Inertia::render('Propositions/PropositionEdit', [
            'proposition' => $proposition,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proposition $proposition)
    {
        $validated = $request->validate([
            'type_action' => ['required', 'in:ajout,modification,suppression'],
            'entite_cible' => ['required', 'string', 'max:50'],
            'donnees_proposees' => ['required', 'json'],
            'valide_par_id' => ['nullable', 'integer', 'exists:users,id'],
            'statut' => ['nullable', 'in:en_attente,validee,rejetee'],
            'priorite' => ['nullable', 'in:normale,urgente'],
        ]);

        $proposition->update($validated);

        return redirect()->route('propositions.index')->with('success', 'Proposition mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proposition $proposition)
    {
        $proposition->delete();
        return redirect()->route('propositions.index')->with('success', 'Proposition supprimée');
    }
}
