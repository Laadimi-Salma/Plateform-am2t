<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = Module::latest()->paginate(15);
        return Inertia::render('Modules/ModulesList', [
            'modules' => $modules,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomModule' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'durée' => ['required', 'integer'],
            'formation_id' => ['required', 'integer', 'exists:formations,id_formation'],
            'ordre' => ['nullable', 'integer'],
            'supports' => ['nullable', 'string'],
            'statut' => ['nullable', 'in:actif,inactif'],
        ]);

        Module::create($validated);

        return redirect()->route('modules.index')->with('success', 'Module créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Module $module)
    {
        return Inertia::render('Modules/ModuleEdit', [
            'module' => $module,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'nomModule' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'durée' => ['required', 'integer'],
            'ordre' => ['nullable', 'integer'],
            'supports' => ['nullable', 'string'],
            'statut' => ['nullable', 'in:actif,inactif'],
        ]);

        $module->update($validated);

        return redirect()->route('modules.index')->with('success', 'Module mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        $module->delete();
        return redirect()->route('modules.index')->with('success', 'Module supprimé');
    }
}
