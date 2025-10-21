<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Inertia\Inertia;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $absences = Absence::latest()->paginate(15);
        return Inertia::render('Absences/AbsencesList', [
            'absences' => $absences,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Absences/AbsenceCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'justifiee' => ['nullable', 'boolean'],
            'justif_fichier' => ['nullable', 'string', 'max:255'],
            'session_id' => ['nullable', 'integer', 'exists:course_sessions,id'],
        ]);

        Absence::create($validated);

        return redirect()->route('absences.index')->with('success', 'Absence créée');
    }

    /**
     * Display the specified resource.
     */
    public function show(Absence $absence)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Absence $absence)
    {
        return Inertia::render('Absences/AbsenceEdit', [
            'absence' => $absence,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Absence $absence)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'justifiee' => ['nullable', 'boolean'],
            'justif_fichier' => ['nullable', 'string', 'max:255'],
            'session_id' => ['nullable', 'integer', 'exists:course_sessions,id'],
        ]);

        $absence->update($validated);

        return redirect()->route('absences.index')->with('success', 'Absence mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Absence $absence)
    {
        $absence->delete();
        return redirect()->route('absences.index')->with('success', 'Absence supprimée');
    }
}
