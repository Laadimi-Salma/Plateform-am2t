<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Etudiant::latest()->paginate(15);
        return Inertia::render('Etudiants/EtudiantsList', [
            'etudiants' => $etudiants,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Etudiants/EtudiantCreate');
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
            'email' => ['required', 'email', 'max:255', 'unique:etudiants,email'],
            'motDePasse' => ['nullable', 'string', 'min:6'],
            'CIN' => ['nullable', 'string', 'max:50', 'unique:etudiants,CIN'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'telephone_parent' => ['nullable', 'string', 'max:30'],
            'dateNaissance' => ['nullable', 'date'],
            'ville' => ['nullable', 'string', 'max:100'],
            'statut' => ['nullable', 'string', 'max:50'],
        ]);

        Etudiant::create($validated);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Etudiant $etudiant)
    {
        return Inertia::render('Etudiants/EtudiantView', [
            'etudiant' => $etudiant,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Etudiant $etudiant)
    {
        return Inertia::render('Etudiants/EtudiantEdit', [
            'etudiant' => $etudiant,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Etudiant $etudiant)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('etudiants', 'email')->ignore($etudiant->id)],
            'motDePasse' => ['nullable', 'string', 'min:6'],
            'CIN' => ['nullable', 'string', 'max:50', Rule::unique('etudiants', 'CIN')->ignore($etudiant->id)],
            'telephone' => ['nullable', 'string', 'max:30'],
            'telephone_parent' => ['nullable', 'string', 'max:30'],
            'dateNaissance' => ['nullable', 'date'],
            'ville' => ['nullable', 'string', 'max:100'],
            'statut' => ['nullable', 'string', 'max:50'],
        ]);

        $etudiant->update($validated);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé');
    }
}
