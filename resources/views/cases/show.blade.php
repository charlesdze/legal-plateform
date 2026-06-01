<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4 space-y-8">
        
        {{-- FIL D'ARIANE / RETOUR --}}
        <a href="{{ route('cases.index') }}" class="inline-flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase italic hover:text-indigo-400 transition-all duration-300 group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour au registre juridique
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            {{-- COLONNE GAUCHE : INFOS & DOCUMENTS --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- CARD PRINCIPALE --}}
                <div class="bg-slate-900/40 border border-slate-800 p-8 md:p-10 rounded-[3rem] backdrop-blur-xl shadow-2xl relative overflow-hidden">
                    {{-- Effet de lumière en fond --}}
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>
                    
                    <div class="flex flex-col md:flex-row justify-between items-start mb-8 gap-6 relative">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="flex h-2 w-2 rounded-full bg-indigo-500 animate-pulse"></span>
                                <span class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.3em] italic">Dossier Certifié Sentinel</span>
                            </div>
                            <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter mt-2 leading-none">
                                {{ $caseFile->title }}
                            </h1>
                        </div>
                        <div class="bg-slate-950/60 p-4 rounded-2xl border border-slate-800 min-w-[180px]">
                            <p class="text-[9px] font-black text-slate-500 uppercase italic mb-1">ID Référence</p>
                            <p class="text-xl font-bold font-mono text-indigo-400 tracking-tighter">{{ $caseFile->reference }}</p>
                        </div>
                    </div>

                    <div class="prose prose-invert max-w-none border-t border-slate-800/50 pt-8">
                        <p class="text-slate-400 leading-relaxed italic text-lg">
                            {{ $caseFile->description ?? 'Aucune description détaillée n\'a été consignée pour ce dossier.' }}
                        </p>
                    </div>
                </div>

                {{-- ZONE DOCUMENTS --}}
                <div class="bg-slate-900/40 border border-slate-800 p-8 md:p-10 rounded-[3rem] backdrop-blur-xl shadow-xl">
                    <div class="flex justify-between items-center mb-8">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-indigo-500/20 rounded-lg">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h2 class="text-xl font-black text-white uppercase italic tracking-tight">Pièces Jointes & Preuves</h2>
                        </div>
                        
                        @if(Auth::user()->role !== 'client')
                            <button class="text-[9px] font-black text-white bg-indigo-600 px-5 py-2.5 rounded-xl uppercase italic hover:bg-indigo-500 hover:shadow-[0_0_15px_rgba(79,70,229,0.4)] transition-all">
                                + Ajouter un PDF
                            </button>
                        @endif
                    </div>
                    
                    {{-- Liste des documents (Simulée pour l'instant) --}}
                    <div class="grid grid-cols-1 gap-4">
                        <div class="flex flex-col items-center justify-center py-16 border-2 border-dashed border-slate-800 rounded-[2.5rem] bg-slate-950/20">
                            <div class="p-4 bg-slate-900 rounded-full mb-4">
                                <svg class="w-8 h-8 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <p class="text-[10px] font-black text-slate-600 uppercase italic tracking-widest">Coffre-fort numérique vide</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- COLONNE DROITE : STATUT & ACTIONS --}}
            <div class="space-y-8">
                {{-- CARD INTERVENANTS --}}
                <div class="bg-slate-900/60 border border-slate-800 p-8 rounded-[2.5rem] border-l-4 border-l-indigo-500 shadow-xl">
                    <p class="text-[10px] font-black text-slate-500 uppercase italic mb-6 tracking-widest">Acteurs du dossier</p>
                    
                    <div class="space-y-6">
                        {{-- Le Client --}}
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 border border-indigo-500/20 flex items-center justify-center font-black text-indigo-500">
                                {{ strtoupper(substr($caseFile->client->name ?? 'C', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-[9px] text-slate-500 font-bold uppercase">Bénéficiaire (Client)</p>
                                <p class="text-white font-black uppercase italic text-sm">{{ $caseFile->client->name ?? 'Inconnu' }}</p>
                            </div>
                        </div>

                        {{-- L'Avocat --}}
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-600/10 border border-emerald-500/20 flex items-center justify-center font-black text-emerald-500 text-xs">
                                AV
                            </div>
                            <div>
                                <p class="text-[9px] text-slate-500 font-bold uppercase">Conseil Juridique (Avocat)</p>
                                <p class="text-white font-black uppercase italic text-sm">{{ $caseFile->user->name ?? 'En attente' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD FINANCIÈRE --}}
                <div class="bg-slate-900/60 border border-slate-800 p-8 rounded-[2.5rem] shadow-xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4">
                        <svg class="w-10 h-10 text-slate-800/30" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/></svg>
                    </div>

                    <p class="text-[10px] font-black text-slate-500 uppercase italic mb-6">Suivi Financier</p>
                    
                    <div class="mb-8">
                        <div class="flex justify-between items-end mb-2">
                            <p class="text-3xl font-black text-white italic">0 <span class="text-[10px] text-slate-500 uppercase not-italic">XAF</span></p>
                            <p class="text-[10px] font-bold text-slate-500 uppercase">Statut : Impayé</p>
                        </div>
                        <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                            <div class="bg-indigo-600 h-full w-0 transition-all duration-1000"></div>
                        </div>
                    </div>

                    @if(Auth::user()->role === 'client')
                        <button class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black uppercase italic py-5 rounded-2xl shadow-lg shadow-emerald-900/20 transition-all transform active:scale-95 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Payer via Mobile Money
                        </button>
                    @else
                        <button class="w-full bg-slate-800 hover:bg-slate-700 text-white font-black uppercase italic py-5 rounded-2xl transition-all border border-slate-700 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 2v-6m1 1h2a2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M9 7a2 2 0 114 0 2 2 0 01-4 0z"></path></svg>
                            Émettre une Facture
                        </button>
                    @endif
                </div>

                {{-- PETIT FOOTER --}}
                <div class="text-center px-4">
                    <p class="text-[8px] font-bold text-slate-700 uppercase tracking-[0.3em]">
                        Document généré le {{ date('d/m/Y à H:i') }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>