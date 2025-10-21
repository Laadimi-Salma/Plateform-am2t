<?php

namespace App\Http\Controllers;

use App\Models\CourseSession;
use Inertia\Inertia;
use Illuminate\Http\Request;

class CourseSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sessions = CourseSession::latest()->paginate(15);
        return Inertia::render('CourseSessions/CourseSessionsList', [
            'sessions' => $sessions,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('CourseSessions/CourseSessionCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'duree' => ['required', 'integer'],
            'salle' => ['nullable', 'string', 'max:100'],
        ]);

        CourseSession::create($validated);

        return redirect()->route('course-sessions.index')->with('success', 'Session créée');
    }

    /**
     * Display the specified resource.
     */
    public function show(CourseSession $courseSession)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourseSession $courseSession)
    {
        return Inertia::render('CourseSessions/CourseSessionEdit', [
            'session' => $courseSession,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CourseSession $courseSession)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'duree' => ['required', 'integer'],
            'salle' => ['nullable', 'string', 'max:100'],
        ]);

        $courseSession->update($validated);

        return redirect()->route('course-sessions.index')->with('success', 'Session mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourseSession $courseSession)
    {
        $courseSession->delete();
        return redirect()->route('course-sessions.index')->with('success', 'Session supprimée');
    }
}
