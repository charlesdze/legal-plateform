<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\LawyerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Si c'est un avocat, on récupère ses rendez-vous reçus
        if ($user->role === 'lawyer') {
            $appointments = Appointment::where('lawyer_id', $user->lawyerProfile->id)
                ->with('client')
                ->orderBy('appointment_date', 'asc')
                ->get();
        } else {
            // Si c'est un client, ses rendez-vous pris
            $appointments = Appointment::where('client_id', $user->id)
                ->with('lawyer.user')
                ->orderBy('appointment_date', 'asc')
                ->get();
        }

        return view('appointments.index', compact('appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lawyer_id' => 'required|exists:lawyer_profiles,id',
            'appointment_date' => 'required|date|after:now',
            'client_notes' => 'nullable|string|max:1000',
        ]);

        // Vérification de collision de créneau
        $exists = Appointment::where('lawyer_id', $request->lawyer_id)
            ->where('appointment_date', $request->appointment_date)
            ->exists();

        if ($exists) {
            return back()->withErrors(['appointment_date' => 'Ce créneau horaire est déjà réservé.']);
        }

        Appointment::create([
            'client_id' => Auth::id(),
            'lawyer_id' => $request->lawyer_id,
            'appointment_date' => $request->appointment_date,
            'client_notes' => $request->client_notes,
            'status' => 'pending',
            'meeting_link' => 'https://meet.jit.si/' . Str::slug(Auth::user()->name) . '-' . Str::random(8),
        ]);

        return redirect()->route('appointments.index')->with('success', 'Rendez-vous sollicité.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        // Seul l'avocat concerné peut valider/annuler
        if (Auth::user()->lawyerProfile->id !== $appointment->lawyer_id) {
            abort(403);
        }

        $request->validate(['status' => 'required|in:confirmed,cancelled,completed']);
        
        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Statut du rendez-vous mis à jour.');
    }
}