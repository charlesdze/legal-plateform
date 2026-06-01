<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Affiche la page des paiements avec l'historique de l'utilisateur.
     */
    public function index()
    {
        // On récupère les paiements de l'utilisateur connecté, du plus récent au plus ancien
        $historique = Auth::user()->payments()->orderBy('created_at', 'desc')->get();
        
        // On calcule le total des dépenses (honoraires versés)
        $depenses = Auth::user()->payments()->where('status', 'confirmed')->sum('amount');

        return view('payments', compact('historique', 'depenses'));
    }

    /**
     * Enregistre et valide instantanément une nouvelle transaction.
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'method' => 'required|string',
        ]);

        // Le statut est forcé à 'confirmed' pour impacter directement les calculs et l'affichage
        Auth::user()->payments()->create([
            'amount' => $request->amount,
            'method' => $request->method,
            'status' => 'confirmed', 
            'transaction_id' => 'PAY-' . strtoupper(uniqid()), // Génère un ID unique
        ]);

        return redirect()->back()->with('success', 'Votre versement a été enregistré et validé avec succès !');
    }
}