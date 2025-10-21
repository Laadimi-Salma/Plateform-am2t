<?php

namespace App\Http\Controllers;

use App\Models\ResourceModel;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = ResourceModel::latest()->paginate(15);
        return Inertia::render('Resources/ResourcesList', [
            'resources' => $resources,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Resources/ResourceCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:document'],
            'fichier' => ['required', 'string', 'max:255'],
            'dateUpload' => ['nullable', 'date'],
        ]);

        ResourceModel::create($validated);

        return redirect()->route('resources.index')->with('success', 'Ressource ajoutée');
    }

    /**
     * Display the specified resource.
     */
    public function show(ResourceModel $resourceModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ResourceModel $resourceModel)
    {
        return Inertia::render('Resources/ResourceEdit', [
            'resource' => $resourceModel,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ResourceModel $resourceModel)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:document'],
            'fichier' => ['required', 'string', 'max:255'],
            'dateUpload' => ['nullable', 'date'],
        ]);

        $resourceModel->update($validated);

        return redirect()->route('resources.index')->with('success', 'Ressource mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ResourceModel $resourceModel)
    {
        $resourceModel->delete();
        return redirect()->route('resources.index')->with('success', 'Ressource supprimée');
    }
}
