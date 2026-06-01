<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseFile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CaseFileController extends Controller
{
    /**
     * Affiche la liste des dossiers selon le rôle.
     */
    public function index()
    {
        $user = Auth::user();

        // Filtrage intelligent selon le rôle
        if ($user->role === 'admin') {
            $cases = CaseFile::with(['user', 'client'])->latest()->get();
        } elseif ($user->role === 'client') {
            // Le client ne voit que les dossiers qui lui sont attribués
            $cases = CaseFile::where('client_id', $user->id)->with('user')->latest()->get();
        } else {
            // L'avocat ne voit que les dossiers qu'il a créés
            $cases = CaseFile::where('user_id', $user->id)->with('client')->latest()->get();
        }

        return view('cases.index', compact('cases'));
    }

    /**
     * Affiche le formulaire de création (Réservé aux Avocats et Admins).
     */
    public function create()
    {
        // Sécurité : Un client ne doit pas créer de dossier
        if (Auth::user()->role === 'client') {
            abort(403, 'Action non autorisée.');
        }

        // On récupère uniquement les utilisateurs enregistrés comme "client"
        $clients = User::where('role', 'client')->orderBy('name')->get();
        
        return view('cases.create', compact('clients'));
    }

    /**
     * Enregistre le dossier en base de données.
     */
    public function store(Request $request)
    {
        $request->validate([
            'reference' => 'required|string|unique:case_files,reference',
            'title' => 'required|string|max:255',
            'client_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
        ]);

        CaseFile::create([
            'reference' => $request->reference,
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(), // L'avocat (ou l'admin) connecté
            'client_id' => $request->client_id, // Le client sélectionné
            'status' => 'en_attente',
        ]);

        return redirect()->route('cases.index')
                         ->with('success', 'Le dossier a été scellé et enregistré avec succès.');
    }

    /**
     * Affiche les détails d'un dossier spécifique.
     */
    public function show(CaseFile $case) // Laravel injecte automatiquement le dossier
{
    $user = Auth::user();

    // SÉCURITÉ : Autoriser seulement l'avocat propriétaire OU le client concerné
    if ($user->role === 'client') {
        if ($case->client_id !== $user->id) {
            // Optionnel : décommenter pour debugger
            // dd("ID Dossier: " . $case->client_id . " | Votre ID: " . $user->id); 
            abort(403, "Accès refusé : Ce dossier ne vous est pas attribué.");
        }
    } 
    
    if ($user->role === 'avocat') {
        if ($case->user_id !== $user->id) {
            abort(403, "Accès refusé : Vous n'êtes pas l'avocat en charge.");
        }
    }

    return view('cases.show', [
        'caseFile' => $case // On passe l'objet à la vue
    ]);
}
}