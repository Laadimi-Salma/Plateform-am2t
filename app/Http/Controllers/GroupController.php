<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
            $groups = Group::latest()->paginate(15);
            return Inertia::render('Groups/GroupsList', [
                'groups' => $groups,
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
            $validated = $request->validate([
                'nomGroupe' => ['required', 'string', 'max:100'],
                'formation_id' => ['required', 'integer', 'exists:formations,id_formation'],
                'capacitéMax' => ['nullable', 'integer'],
                'salle_principale' => ['nullable', 'string', 'max:255'],
                'statut' => ['nullable', 'in:actif,complet,cloturé'],
            ]);

            Group::create($validated);

            return redirect()->route('groups.index')->with('success', 'Groupe créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        //
            return Inertia::render('Groups/GroupEdit', [
                'group' => $group,
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Group $group)
    {
        //
            $validated = $request->validate([
                'nomGroupe' => ['required', 'string', 'max:100'],
                'formation_id' => ['required', 'integer', 'exists:formations,id_formation'],
                'capacitéMax' => ['nullable', 'integer'],
                'salle_principale' => ['nullable', 'string', 'max:255'],
                'statut' => ['nullable', 'in:actif,complet,cloturé'],
            ]);

            $group->update($validated);

            return redirect()->route('groups.index')->with('success', 'Groupe mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        //
            $group->delete();
            return redirect()->route('groups.index')->with('success', 'Groupe supprimé');
    }
}
