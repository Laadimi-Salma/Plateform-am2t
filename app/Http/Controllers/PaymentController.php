<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Inertia\Inertia;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::latest()->paginate(15);
        return Inertia::render('Payments/PaymentsList', [
            'payments' => $payments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Payments/PaymentCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'etudiant_id' => ['required', 'integer', 'exists:etudiants,id'],
            'etudiant_nom' => ['required', 'string', 'max:200'],
            'formation_id' => ['nullable', 'integer', 'exists:formations,id_formation'],
            'formation_nom' => ['nullable', 'string', 'max:200'],
            'montant_total' => ['required', 'numeric'],
            'montant_paye' => ['required', 'numeric'],
            'montant_restant' => ['required', 'numeric'],
            'recu_numero' => ['required', 'string', 'max:50', 'unique:payments,recu_numero'],
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')->with('success', 'Paiement créé');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        return Inertia::render('Payments/PaymentEdit', [
            'payment' => $payment,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'etudiant_id' => ['required', 'integer', 'exists:etudiants,id'],
            'etudiant_nom' => ['required', 'string', 'max:200'],
            'formation_id' => ['nullable', 'integer', 'exists:formations,id_formation'],
            'formation_nom' => ['nullable', 'string', 'max:200'],
            'montant_total' => ['required', 'numeric'],
            'montant_paye' => ['required', 'numeric'],
            'montant_restant' => ['required', 'numeric'],
            'recu_numero' => ['required', 'string', 'max:50', 'unique:payments,recu_numero,' . $payment->id_paiement . ',id_paiement'],
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')->with('success', 'Paiement mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Paiement supprimé');
    }
}
