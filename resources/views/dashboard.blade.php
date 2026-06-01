<x-app-layout>
    <div class="max-w-[1600px] mx-auto space-y-12 px-4 sm:px-6 lg:px-8 py-6">

        {{-- EN-TÊTE ET ACTIONS RAPIDES --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 border-b border-slate-800 pb-8">
            <div>
                <h1 class="text-4xl lg:text-5xl font-black text-white tracking-tight uppercase font-lexend">
                    Console <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-blue-500">Juridique</span>
                </h1>
                <div class="flex items-center gap-3 mt-3">
                    {{-- Status Indicator --}}
                    <span class="relative flex h-3 w-3">
                        @if($activeMeeting)
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 shadow-[0_0_15px_rgba(16,185,129,0.6)]"></span>
                        @else
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-slate-700"></span>
                        @endif
                    </span>
                    <p class="text-slate-400 text-[11px] font-bold uppercase tracking-[0.2em]">
                        {{ $activeMeeting ? 'Session de visioconférence en ligne' : 'Aucune session active' }}
                    </p>
                </div>
            </div>

            {{-- Bloc parent des boutons bridé en largeur --}}
            <div class="flex flex-row items-center justify-start gap-3 w-auto max-w-max">
                {{-- Cabinet Virtuel --}}
                <a href="{{ route('video.room') }}" class="group inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white h-9 px-4 rounded-xl text-[11px] font-black uppercase tracking-[0.15em] transition-all duration-300 shadow-md shadow-emerald-950/40 hover:-translate-y-0.5 active:translate-y-0 shrink-0 w-auto">
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>Cabinet Virtuel</span>
                </a>

                {{-- Régler Honoraires --}}
                <a href="{{ route('payment.index') }}" class="group inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 h-9 px-4 rounded-xl text-[11px] font-black uppercase tracking-[0.15em] transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0 shrink-0 w-auto">
                    <svg class="w-3.5 h-3.5 text-indigo-400 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>Régler Honoraires</span>
                </a>
            </div>
        </div>

        {{-- GRILLE DE STATISTIQUES --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            {{-- Dossiers --}}
            <div class="relative group bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-8 rounded-3xl transition-all duration-300 hover:border-indigo-500/40 hover:shadow-2xl hover:shadow-indigo-500/5">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider font-lexend">Dossiers Actifs</span>
                    <div class="p-3 bg-indigo-500/10 rounded-xl text-indigo-400 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2 mb-2">
                    <span class="text-6xl font-black text-white tracking-tight font-lexend">{{ $dossiersCount }}</span>
                    <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">En cours</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">Gestion documentaire et archivage synchronisés.</p>
            </div>

            {{-- Chiffre d'Affaires --}}
            <div class="relative group bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-8 rounded-3xl transition-all duration-300 hover:border-emerald-500/40 hover:shadow-2xl hover:shadow-emerald-500/5 overflow-hidden">
                <div class="absolute top-0 left-0 h-[3px] w-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider font-lexend">Volume d'Affaires</span>
                    <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-400 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mb-2">
                    <span class="text-4xl lg:text-5xl font-black text-white tracking-tight font-lexend">
                        {{ number_format($revenus, 0, ',', ' ') }}
                    </span>
                    <span class="text-sm font-black text-emerald-400 ml-1 tracking-wider">XAF</span>
                </div>
                <p class="text-xs text-slate-400 font-medium flex items-center gap-1.5">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Transactions sécurisées et auditées.
                </p>
            </div>

            {{-- Coffre-fort --}}
            <div class="relative group bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-8 rounded-3xl transition-all duration-300 hover:border-indigo-500/40 hover:shadow-2xl hover:shadow-indigo-500/5 overflow-hidden flex flex-col justify-between">
                <div class="absolute -top-6 -right-6 opacity-[0.03] group-hover:opacity-[0.07] text-white transition-opacity duration-500 pointer-events-none">
                    <svg class="w-36 h-36" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 6c1.4 0 2.5 1.1 2.5 2.5S13.4 12 12 12s-2.5-1.1-2.5-2.5S10.6 7 12 7zm-5 10.5c0-1.67 3.33-2.5 5-2.5s5 .83 5 2.5V19c-1.5 1.5-3.5 2-5 2s-3.5-.5-5-2v-1.5z"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-[11px] font-black text-indigo-400 uppercase tracking-widest font-lexend">Espace Sécurisé</span>
                        <span class="bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider">AES-256</span>
                    </div>
                    <p class="text-sm text-slate-300 font-medium leading-relaxed mb-6">
                        Échange de pièces confidentielles et justificatives avec chiffrement de bout en bout.
                    </p>
                </div>
                <div>
                    <button class="inline-flex items-center gap-2 text-[10px] font-black text-white border-b-2 border-indigo-500 hover:border-indigo-400 pb-0.5 uppercase tracking-[0.15em] transition-colors group">
                        Ouvrir le coffre-fort 
                        <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>