<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        // Seul l'admin passe
        if (Auth::user()->role !== 'admin') { abort(403); }

        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Rôle mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }
}