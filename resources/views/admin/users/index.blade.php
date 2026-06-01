<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-black text-white uppercase italic tracking-tighter">
                Gestion des <span class="text-rose-500">Utilisateurs</span>
            </h1>
            <a href="{{ route('dashboard') }}" class="text-[10px] font-black text-slate-500 hover:text-white uppercase italic tracking-widest transition-colors">
                &larr; Retour au Dashboard
            </a>
        </div>

        <div class="bg-slate-900/40 border border-slate-800 rounded-[2.5rem] overflow-hidden backdrop-blur-xl shadow-2xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-950/50">
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-widest">Identité du Membre</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Niveau d'Accès</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-widest">Modifier le Grade</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @foreach($users as $user)
                    <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition-all">
                        {{-- Nom & Email --}}
                        <td class="p-6">
                            <p class="font-black text-white uppercase italic text-sm tracking-tight">{{ $user->name }}</p>
                            <p class="text-[10px] text-slate-500 font-mono">{{ $user->email }}</p>
                        </td>

                        {{-- Badge Rôle --}}
                        <td class="p-6 text-center">
                            <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-tighter 
                                {{ $user->role === 'admin' ? 'bg-rose-500/20 text-rose-400 border border-rose-500/30' : ($user->role === 'avocat' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-slate-700/50 text-slate-400') }}">
                                {{ $user->role }}
                            </span>
                        </td>

                        {{-- Formulaire Changement de Rôle --}}
                        <td class="p-6">
                            <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="flex gap-2">
                                @csrf @method('PATCH')
                                <select name="role" class="bg-slate-950 border-slate-700 rounded-xl text-[10px] font-black text-white px-4 py-2 focus:ring-rose-500 uppercase italic">
                                    <option value="client" {{ $user->role == 'client' ? 'selected' : '' }}>Client</option>
                                    <option value="avocat" {{ $user->role == 'avocat' ? 'selected' : '' }}>Avocat</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <button type="submit" class="bg-slate-800 hover:bg-rose-600 p-2 rounded-xl transition-all text-white group">
                                    <svg class="w-4 h-4 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </button>
                            </form>
                        </td>

                        {{-- Suppression --}}
                        <td class="p-6 text-center">
                            @if($user->id !== Auth::id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-600 hover:text-rose-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                            @else
                                <span class="text-[8px] font-black text-slate-700 uppercase italic">Toi (Actif)</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>