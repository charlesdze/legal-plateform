<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LegalCaseController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cases = ($user->role === 'lawyer') 
            ? LegalCase::where('lawyer_id', $user->lawyerProfile->id)->with('client')->get()
            : LegalCase::where('client_id', $user->id)->with('lawyer.user')->get();

        return view('cases.index', compact('cases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $appointment = Appointment::findOrFail($request->appointment_id);

        LegalCase::create([
            'title' => $request->title,
            'client_id' => $appointment->client_id,
            'lawyer_id' => $appointment->lawyer_id,
            'status' => 'open',
        ]);

        return back()->with('success', 'Dossier juridique ouvert avec succès.');
    }
}