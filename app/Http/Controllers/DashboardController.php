<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CaseFile;
use App\Models\Payment;
use App\Models\User;
use App\Models\Appointment;

class DashboardController extends Controller
{
    /**
     * Aiguillage central vers le dashboard correspondant au rôle de l'utilisateur.
     */
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        $activeMeeting = false; // Statut par défaut pour la pastille de visio

        // --- 1. LOGIQUE ADMINISTRATEUR ---
        if ($user->role === 'admin') {
            try {
                $totalUsers = User::count();
                $totalCases = CaseFile::count();
                $globalRevenue = Payment::where('status', 'confirmed')->sum('amount');
            } catch (\Exception $e) {
                $totalUsers = $totalCases = $globalRevenue = 0;
            }
            return view('dashboard-admin', compact('totalUsers', 'totalCases', 'globalRevenue', 'activeMeeting'));
        }

        // --- 2. LOGIQUE CLIENT ---
        if ($user->role === 'client') {
            try {
                // Dossiers où l'utilisateur est enregistré comme client
                $dossiersCount = CaseFile::where('client_id', $userId)->count();
                // Somme des honoraires payés par ce client
                $depenses = Payment::where('user_id', $userId)
                    ->where('status', 'confirmed')
                    ->sum('amount');
            } catch (\Exception $e) {
                $dossiersCount = 0;
                $depenses = 0;
            }
            return view('dashboard-client', compact('dossiersCount', 'depenses', 'activeMeeting'));
        }

        // --- 3. LOGIQUE AVOCAT (Défaut) ---
        try {
            // Dossiers créés/gérés par l'avocat
            $dossiersCount = CaseFile::where('user_id', $userId)->count();
            // Revenus générés par l'avocat
            $revenus = Payment::where('user_id', $userId)
                ->where('status', 'confirmed')
                ->sum('amount');
        } catch (\Exception $e) {
            $dossiersCount = 0;
            $revenus = 0;
        }

        return view('dashboard', compact('dossiersCount', 'revenus', 'activeMeeting'));
    }

    /**
     * Affiche l'interface de Visioconférence (Cabinet Virtuel).
     */
    public function videoRoom()
    {
        return view('video');
    }

    /**
     * Gestion de l'historique financier (Paiements/Revenus).
     */
    public function paymentIndex()
    {
        $user = Auth::user();
        
        try {
            // L'administrateur voit tout, les autres voient leurs transactions
            $query = Payment::query();
            if ($user->role !== 'admin') {
                $query->where('user_id', $user->id);
            }
            
            $historique = $query->latest()->get();
        } catch (\Exception $e) {
            $historique = collect();
        }

        return view('payments', compact('historique'));
    }

    /**
     * Liste filtrée des dossiers selon le rôle.
     */
    public function casesIndex()
    {
        $user = Auth::user();
        
        try {
            if ($user->role === 'admin') {
                $cases = CaseFile::latest()->get();
            } elseif ($user->role === 'client') {
                $cases = CaseFile::where('client_id', $user->id)->latest()->get();
            } else {
                $cases = CaseFile::where('user_id', $user->id)->latest()->get();
            }
        } catch (\Exception $e) {
            $cases = collect();
        }

        return view('cases.index', compact('cases'));
    }
}