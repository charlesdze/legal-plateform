<x-app-layout>
    <div class="max-w-7xl mx-auto py-10">
        {{-- HEADER DE LA PAGE --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div>
                <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">
                    Registre des <span class="text-indigo-500">Dossiers</span>
                </h1>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.3em] mt-2 italic">Index global des procédures en cours</p>
            </div>

            {{-- Bouton visible uniquement pour l'Avocat et l'Admin --}}
            @if(Auth::user()->role !== 'client')
                <a href="{{ route('cases.create') }}" class="inline-flex items-center gap-3 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase italic px-8 py-4 rounded-2xl shadow-xl shadow-indigo-900/20 transition-all group">
                    <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    Nouvelle Ouverture
                </a>
            @endif
        </div>

        {{-- GRILLE DES DOSSIERS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($cases as $case)
                <div class="bg-slate-900/20 border border-slate-800 p-8 rounded-[2.5rem] backdrop-blur-sm hover:border-indigo-500/50 transition-all group relative overflow-hidden">
                    {{-- Décoration de fond --}}
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-600/5 rounded-full blur-2xl group-hover:bg-indigo-600/10 transition-colors"></div>

                    {{-- Entête de la Carte --}}
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <p class="text-[9px] font-black text-indigo-500 uppercase tracking-widest mb-1 italic">Référence</p>
                            <h3 class="text-white font-bold font-mono tracking-tight">{{ $case->reference }}</h3>
                        </div>
                        {{-- Badge de Statut --}}
                        <span class="text-[8px] font-black uppercase px-3 py-1 rounded-full border 
                            {{ $case->status === 'en_cours' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20' : 'bg-amber-500/10 text-amber-500 border-amber-500/20' }}">
                            {{ str_replace('_', ' ', $case->status) }}
                        </span>
                    </div>

                    {{-- Corps de la Carte --}}
                    <div class="mb-8">
                        <h4 class="text-lg font-black text-slate-200 uppercase italic leading-tight mb-3 group-hover:text-white transition-colors">
                            {{ Str::limit($case->title, 50) }}
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-lg bg-slate-800 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <p class="text-[10px] font-bold text-slate-500 uppercase italic">
                                    Client : <span class="text-slate-300">{{ $case->client->name }}</span>
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-lg bg-slate-800 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <p class="text-[10px] font-bold text-slate-500 uppercase italic">
                                    Ouvert le : <span class="text-slate-300">{{ $case->created_at->format('d.m.Y') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-4">
                        <a href="{{ route('cases.show', $case) }}" class="flex-1 text-center bg-slate-800 hover:bg-slate-700 text-white text-[10px] font-black uppercase italic py-3 rounded-xl transition-colors">
                            Consulter Data
                        </a>
                        @if(Auth::user()->role === 'client')
                        <a href="#" class="w-12 h-10 flex items-center justify-center bg-indigo-600/10 border border-indigo-500/20 text-indigo-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center border-2 border-dashed border-slate-800 rounded-[3rem]">
                    <p class="text-slate-600 font-black uppercase italic tracking-widest">Aucun dossier actif détecté sur le réseau</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>