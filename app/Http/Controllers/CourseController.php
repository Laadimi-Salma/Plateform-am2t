<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Inertia\Inertia;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::latest()->paginate(15);
        return Inertia::render('Courses/CoursesList', [
            'courses' => $courses,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Courses/CourseCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'support' => ['nullable', 'string', 'max:255'],
        ]);

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Cours créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return Inertia::render('Courses/CourseEdit', [
            'course' => $course,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'support' => ['nullable', 'string', 'max:255'],
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Cours mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Cours supprimé');
    }
}
