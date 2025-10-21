<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::latest()->paginate(15);
        return Inertia::render('Schedules/SchedulesList', [
            'schedules' => $schedules,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Schedules/ScheduleCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'module_id' => ['required', 'string', 'max:100'],
            'jour' => ['required', 'in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi,Dimanche'],
            'heureDebut' => ['nullable', 'date_format:H:i'],
            'heureFin' => ['nullable', 'date_format:H:i'],
            'salle' => ['nullable', 'string'],
            'semestre' => ['nullable', 'string', 'max:20'],
        ]);

        Schedule::create($validated);

        return redirect()->route('schedules.index')->with('success', 'Planning créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        return Inertia::render('Schedules/ScheduleView', [
            'schedule' => $schedule,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        return Inertia::render('Schedules/ScheduleEdit', [
            'schedule' => $schedule,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'module_id' => ['required', 'string', 'max:100'],
            'jour' => ['required', 'in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi,Dimanche'],
            'heureDebut' => ['nullable', 'date_format:H:i'],
            'heureFin' => ['nullable', 'date_format:H:i'],
            'salle' => ['nullable', 'string'],
            'semestre' => ['nullable', 'string', 'max:20'],
        ]);

        $schedule->update($validated);

        return redirect()->route('schedules.index')->with('success', 'Planning mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Planning supprimé');
    }
}
