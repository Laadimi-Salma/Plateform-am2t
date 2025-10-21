<?php

namespace App\Http\Controllers;

use App\Models\Request as Demande;
use Inertia\Inertia;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $requests = Demande::latest()->paginate(15);
        return Inertia::render('Requests/RequestsList', [
            'requests' => $requests,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'étudiant_id' => ['required', 'integer', 'exists:etudiants,id'],
            'type' => ['required', 'in:attestation,relevé,certificat,autre'],
            'description' => ['nullable', 'string'],
            'dateDemande' => ['nullable', 'date'],
        ]);

        Demande::create($validated);

        return redirect()->route('requests.index')->with('success', 'Demande créée');
    }

    /**
     * Display the specified resource.
     */
    public function show(Demande $request)
    {
        return Inertia::render('Requests/RequestView', [
            'request' => $request,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Demande $requestModel)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:attestation,relevé,certificat,autre'],
            'description' => ['nullable', 'string'],
            'statut' => ['nullable', 'in:en_attente,en_traitement,approuvée,refusée'],
        ]);

        $requestModel->update($validated);

        return redirect()->route('requests.index')->with('success', 'Demande mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Demande $request)
    {
        $request->delete();
        return redirect()->route('requests.index')->with('success', 'Demande supprimée');
    }
}
