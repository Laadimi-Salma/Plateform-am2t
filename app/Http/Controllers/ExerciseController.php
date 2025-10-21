<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exercises = Exercise::latest()->paginate(15);
        return Inertia::render('Exercises/ExercisesList', [
            'exercises' => $exercises,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Exercises/ExerciseCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:QCM,question_ouverte,exercice_pratique,projet'],
            'tempsLimite' => ['nullable', 'integer'],
        ]);

        Exercise::create($validated);

        return redirect()->route('exercises.index')->with('success', 'Exercice créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Exercise $exercise)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Exercise $exercise)
    {
        return Inertia::render('Exercises/ExerciseEdit', [
            'exercise' => $exercise,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Exercise $exercise)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:QCM,question_ouverte,exercice_pratique,projet'],
            'tempsLimite' => ['nullable', 'integer'],
        ]);

        $exercise->update($validated);

        return redirect()->route('exercises.index')->with('success', 'Exercice mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exercise $exercise)
    {
        $exercise->delete();
        return redirect()->route('exercises.index')->with('success', 'Exercice supprimé');
    }
}
