<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Inertia\Inertia;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::latest()->paginate(15);
        return Inertia::render('Grades/GradesList', [
            'grades' => $grades,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Grades/GradeCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'note' => ['required', 'numeric'],
            'dateEvaluation' => ['required', 'date'],
            'exam_id' => ['nullable', 'integer', 'exists:exams,id'],
        ]);

        Grade::create($validated);

        return redirect()->route('grades.index')->with('success', 'Note créée');
    }

    /**
     * Display the specified resource.
     */
    public function show(Grade $grade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Grade $grade)
    {
        return Inertia::render('Grades/GradeEdit', [
            'grade' => $grade,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'note' => ['required', 'numeric'],
            'dateEvaluation' => ['required', 'date'],
            'exam_id' => ['nullable', 'integer', 'exists:exams,id'],
        ]);

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Note mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Note supprimée');
    }
}
