<x-app-layout>
    <div class="max-w-[1600px] mx-auto py-12 px-4 sm:px-6 lg:px-8 space-y-12">

        {{-- EN-TÊTE CLIENT PREMIUM --}}
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 border-b border-slate-800 pb-10 relative">
            <div class="relative">
                <div class="absolute -left-12 -top-12 w-40 h-40 bg-indigo-600/10 rounded-full blur-[80px] pointer-events-none"></div>
                
                <h1 class="text-4xl lg:text-5xl font-black text-white tracking-tight uppercase font-lexend relative">
                    Espace <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-blue-500">Client</span>
                </h1>
                <div class="flex items-center gap-3 mt-3 relative">
                    <div class="flex items-center gap-2 bg-slate-900/80 px-3 py-1.5 rounded-full border border-slate-800">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse shadow-[0_0_10px_rgba(16,185,129,0.6)]"></span>
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Protection Juridique Active</p>
                    </div>
                </div>
            </div>

            {{-- Zone des boutons corrigée (Largeur minimale et contrôlée, pas d'étirement) --}}
            <div class="flex flex-row items-center justify-start gap-3 w-auto max-w-max">
                {{-- Bouton Cabinet Virtuel (Visio) --}}
                <a href="{{ route('video.room') }}" class="group relative overflow-hidden inline-flex items-center justify-center gap-2.5 bg-indigo-600 hover:bg-indigo-500 text-white px-5 rounded-xl text-[11px] font-black uppercase tracking-[0.15em] transition-all duration-300 shadow-lg shadow-indigo-900/30 hover:-translate-y-0.5 active:translate-y-0 !h-10 !w-auto shrink-0 whitespace-nowrap">
                    <div class="absolute inset-0 bg-white/10 translate-x-[-100%] group-hover:translate-x-0 transition-transform duration-500"></div>
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>Cabinet Virtuel</span>
                </a>
                
                {{-- Bouton Règlement Honoraires --}}
                <a href="{{ route('payment.index') }}" class="inline-flex items-center justify-center gap-2.5 bg-white hover:bg-slate-100 text-slate-950 px-5 rounded-xl text-[11px] font-black uppercase tracking-[0.15em] transition-all duration-300 shadow-xl hover:-translate-y-0.5 active:translate-y-0 !h-10 !w-auto shrink-0 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-slate-900" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    <span>Régler Honoraires</span>
                </a>
            </div>
        </div>

        {{-- GRID STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            
            {{-- Carte 1 : Mes Affaires --}}
            <div class="group bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-8 rounded-3xl relative overflow-hidden transition-all duration-300 hover:border-indigo-500/40">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider font-lexend">Procédures en cours</span>
                    <div class="p-2 bg-indigo-500/10 rounded-lg text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-end gap-4">
                    <span class="text-6xl lg:text-7xl font-black text-white tracking-tight font-lexend leading-none">
                        {{ $dossiersCount ?? 0 }}
                    </span>
                    <div class="h-1.5 w-16 bg-slate-800 rounded-full overflow-hidden mb-2">
                        <div class="h-full bg-indigo-500 w-2/3 animate-pulse"></div>
                    </div>
                </div>
            </div>

            {{-- Carte 2 : Total Honoraires --}}
            <div class="relative group bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-8 rounded-3xl transition-all duration-300 hover:border-indigo-500/40 overflow-hidden">
                <div class="absolute top-0 left-0 h-[3px] w-full bg-gradient-to-r from-indigo-500 to-blue-500"></div>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider font-lexend">Solde Honoraires</span>
                    <div class="p-2 bg-slate-800 rounded-lg text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex flex-col items-start mb-2">
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl lg:text-5xl font-black text-white tracking-tight font-lexend">
                            {{ number_format($depenses ?? 0, 0, ',', ' ') }}
                        </span>
                        <span class="text-sm font-black text-slate-500 tracking-wider ml-1">XAF</span>
                    </div>
                    <a href="{{ route('payment.index') }}" class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest hover:text-indigo-300 transition-colors mt-3 flex items-center gap-1 group">
                        Voir l'historique 
                        <span class="inline-block transition-transform group-hover:translate-x-0.5">→</span>
                    </a>
                </div>
            </div>

            {{-- Carte 3 : Mon Avocat --}}
            <div class="bg-slate-900/50 border border-slate-800 p-8 rounded-3xl relative group transition-all duration-300 hover:border-slate-700">
                <div class="flex justify-between items-center mb-5">
                    <span class="text-[11px] font-black text-indigo-400 uppercase tracking-wider font-lexend">Conseil Assigné</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 uppercase tracking-wider">Titulaire</span>
                </div>
                
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-600 to-blue-700 flex items-center justify-center font-black text-lg text-white shadow-md shadow-indigo-950/50">
                        K
                    </div>
                    <div>
                        <p class="text-base text-white font-black tracking-tight font-lexend">Me. Christian Kamga</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Avocat au Barreau</p>
                    </div>
                </div>
                <button class="w-full py-3.5 bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all duration-300">
                    Ouvrir une discussion
                </button>
            </div>
        </div>

        {{-- FOOTER DOCUMENTS / COFFRE-FORT --}}
        <div class="bg-gradient-to-r from-slate-900 to-slate-950 border border-slate-800 p-6 sm:p-8 rounded-2xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-500/10 rounded-xl text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-black uppercase text-xs tracking-wider font-lexend">Coffre-fort Numérique</p>
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mt-0.5">Espace d'échange documentaire scellé</p>
                </div>
            </div>
            <a href="#" class="w-full sm:w-auto text-center px-6 py-3.5 bg-slate-800 hover:bg-slate-700 rounded-xl text-[10px] font-black text-white uppercase tracking-widest transition-all border border-slate-700">
                Explorer les archives
            </a>
        </div>
    </div>
</x-app-layout>