<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Inertia\Inertia;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notifications = Notification::latest()->paginate(15);
        return Inertia::render('Notifications/NotificationsList', [
            'notifications' => $notifications,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'destinataire_id' => ['required', 'integer'],
            'typeDestinataire' => ['required', 'in:admin,formateur,étudiant'],
            'titre' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string'],
            'priorité' => ['nullable', 'in:normale,urgente'],
            'type_notification' => ['nullable', 'in:info,alerte,rappel,validation'],
        ]);

        Notification::create($validated);

        return redirect()->route('notifications.index')->with('success', 'Notification envoyée');
    }

    /**
     * Display the specified resource.
     */
    public function show(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string'],
            'lu' => ['nullable', 'boolean'],
        ]);

        $notification->update($validated);

        return redirect()->route('notifications.index')->with('success', 'Notification mise à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('notifications.index')->with('success', 'Notification supprimée');
    }
}
