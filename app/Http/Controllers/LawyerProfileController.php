<?php

namespace App\Http\Controllers;

use App\Models\LawyerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LawyerProfileController extends Controller
{
    // Liste des avocats (Vue Client)
    public function index()
    {
        $lawyers = LawyerProfile::with('user')
            ->where('is_available', true)
            ->latest()
            ->paginate(12);
            
        return view('lawyers.index', compact('lawyers'));
    }

    // Détails d'un avocat
    public function show(LawyerProfile $lawyerProfile)
    {
        return view('lawyers.show', ['lawyer' => $lawyerProfile->load('user')]);
    }

    // Formulaire d'édition (Vue Avocat uniquement)
    public function edit()
    {
        $profile = Auth::user()->lawyerProfile;
        return view('lawyer.profile.edit', compact('profile'));
    }

    // Mise à jour du profil
    public function update(Request $request)
    {
        $profile = Auth::user()->lawyerProfile;

        $validated = $request->validate([
            'specialty' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'consultation_fee' => 'required|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        $profile->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}