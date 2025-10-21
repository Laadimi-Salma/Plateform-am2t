<?php

namespace App\Http\Controllers;

use App\Models\Formateur;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formateurs = Formateur::latest()->paginate(15);
        return Inertia::render('Formateurs/FormateursList', [
            'formateurs' => $formateurs,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Formateurs/FormateurCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:formateurs,email'],
            'motDePasse' => ['nullable', 'string', 'min:6'],
            'CIN' => ['nullable', 'string', 'max:50', 'unique:formateurs,CIN'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'specialite' => ['nullable', 'string', 'max:150'],
            'experience' => ['nullable', 'string', 'max:255'],
            'dateEmbauche' => ['nullable', 'date'],
            'salaire' => ['nullable', 'numeric'],
            'statut' => ['nullable', 'string', 'max:50'],
        ]);

        Formateur::create($validated);

        return redirect()->route('formateurs.index')->with('success', 'Formateur créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Formateur $formateur)
    {
        return Inertia::render('Formateurs/FormateurView', [
            'formateur' => $formateur,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Formateur $formateur)
    {
        return Inertia::render('Formateurs/FormateurEdit', [
            'formateur' => $formateur,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Formateur $formateur)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('formateurs', 'email')->ignore($formateur->id)],
            'motDePasse' => ['nullable', 'string', 'min:6'],
            'CIN' => ['nullable', 'string', 'max:50', Rule::unique('formateurs', 'CIN')->ignore($formateur->id)],
            'telephone' => ['nullable', 'string', 'max:30'],
            'specialite' => ['nullable', 'string', 'max:150'],
            'experience' => ['nullable', 'string', 'max:255'],
            'dateEmbauche' => ['nullable', 'date'],
            'salaire' => ['nullable', 'numeric'],
            'statut' => ['nullable', 'string', 'max:50'],
        ]);

        $formateur->update($validated);

        return redirect()->route('formateurs.index')->with('success', 'Formateur mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Formateur $formateur)
    {
        $formateur->delete();
        return redirect()->route('formateurs.index')->with('success', 'Formateur supprimé');
    }
}
