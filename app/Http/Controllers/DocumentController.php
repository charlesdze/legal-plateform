<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function store(Request $request, LegalCase $case)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,jpg,png|max:5120', // 5MB max
            'title' => 'required|string|max:255',
        ]);

        // Upload vers le disque 'private' (non accessible via URL publique)
        $path = $request->file('file')->store('cases/' . $case->id, 'private');

        Document::create([
            'legal_case_id' => $case->id,
            'user_id' => Auth::id(),
            'title' => $request->title,
            'file_path' => $path,
            'file_type' => $request->file('file')->getClientOriginalExtension(),
        ]);

        return back()->with('success', 'Document ajouté au dossier.');
    }

    public function download(Document $document)
    {
        // Vérification élémentaire de sécurité
        if (Auth::id() !== $document->user_id && Auth::user()->role !== 'admin') {
             // Logique plus poussée : vérifier si l'user appartient au LegalCase
             abort(403);
        }

        return Storage::disk('private')->download($document->file_path, $document->title);
    }
}