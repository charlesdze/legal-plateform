<x-app-layout>
    <div class="max-w-[1200px] mx-auto py-12 px-4 sm:px-6 space-y-12">
        
        {{-- EN-TÊTE DYNAMIQUE --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 border-b border-slate-800 pb-8 relative">
            <div class="relative">
                <div class="absolute -left-10 -top-10 w-32 h-32 bg-indigo-600/10 rounded-full blur-[60px] pointer-events-none"></div>
                <h1 class="text-4xl font-black text-white tracking-tight uppercase font-lexend">
                    Flux <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-blue-500">Financier</span>
                </h1>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mt-2">Terminal de règlement sécurisé</p>
            </div>
            
            <div class="w-full sm:w-auto bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 px-6 py-4 rounded-2xl flex items-center justify-between sm:justify-start gap-6 shadow-xl">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider text-left leading-tight font-lexend">
                    Total<br>Investi
                </span>
                <span class="text-2xl font-black text-white tracking-tight font-lexend">
                    {{ number_format($depenses ?? 0, 0, ',', ' ') }} <span class="text-xs font-bold text-slate-500 tracking-wide ml-1">XAF</span>
                </span>
            </div>
        </div>

        {{-- ALERTES DE SUCCÈS OU D'ERREUR --}}
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 p-4 rounded-xl flex items-center gap-3 animate-fade-in">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                <p class="text-emerald-400 text-[10px] font-black uppercase tracking-widest">{{ session('success') }}</p>
            </div>
        @endif

        {{-- FORMULAIRE DE PAIEMENT (SIMULATION) --}}
        <div class="bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-6 sm:p-10 rounded-3xl relative overflow-hidden group transition-all duration-300 hover:border-indigo-500/20">
            {{-- Décoration subtile en arrière-plan --}}
            <div class="absolute top-0 right-0 p-8 opacity-[0.03] group-hover:opacity-[0.06] transition-opacity pointer-events-none text-white">
                <svg class="w-32 h-32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
            </div>

            <div class="relative z-10 max-w-2xl">
                <h2 class="text-xl font-black text-white uppercase tracking-wider font-lexend mb-8">
                    Nouveau <span class="text-indigo-400">Versement</span>
                </h2>
                
                <form action="{{ route('payment.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Champ Montant --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider ml-1">Montant à régler (XAF)</label>
                            <input type="number" name="amount" required placeholder="Ex: 50 000" 
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl p-4 text-white font-bold transition-all placeholder:text-slate-700 focus:ring-0">
                        </div>

                        {{-- Mode de paiement --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider ml-1">Méthode de transfert</label>
                            <select name="method" class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl p-4 text-white font-bold text-sm transition-all focus:ring-0">
                                <option value="momo">Mobile Money</option>
                                <option value="om">Orange Money</option>
                                <option value="card">Carte Bancaire</option>
                            </select>
                        </div>
                    </div>

                    {{-- Zone d'action avec bouton ajusté et compact --}}
                    <div class="pt-2 flex justify-start">
                        <button type="submit" class="inline-flex items-center justify-center gap-2.5 bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl text-[11px] font-black uppercase tracking-[0.15em] transition-all duration-300 shadow-md shadow-indigo-950/40 hover:-translate-y-0.5 active:translate-y-0 group">
                            <span>Initialiser la transaction</span>
                            <svg class="w-3.5 h-3.5 text-white transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABLEAU D'HISTORIQUE --}}
        <div class="space-y-6">
            <div class="flex items-center gap-3 px-1">
                <span class="w-6 h-[2px] bg-indigo-500/50 rounded-full"></span>
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest font-lexend">
                    Historique des mouvements
                </h3>
            </div>

            <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[600px]">
                        <thead>
                            <tr class="bg-slate-900/60 border-b border-slate-800">
                                <th class="px-6 py-4.5 text-[10px] font-black text-slate-400 uppercase tracking-wider font-lexend">ID Log</th>
                                <th class="px-6 py-4.5 text-[10px] font-black text-slate-400 uppercase tracking-wider font-lexend">Valeur</th>
                                <th class="px-6 py-4.5 text-[10px] font-black text-slate-400 uppercase tracking-wider font-lexend text-center">Horodatage</th>
                                <th class="px-6 py-4.5 text-[10px] font-black text-slate-400 uppercase tracking-wider font-lexend text-right">Certification</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/40">
                            @forelse($historique as $paiement)
                                <tr class="hover:bg-slate-900/40 transition-colors group">
                                    <td class="px-6 py-4 font-mono text-[11px] text-indigo-400">
                                        #{{ str_pad($paiement->id, 5, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-white font-black font-lexend tracking-tight">
                                            {{ number_format($paiement->amount, 0, ',', ' ') }}
                                        </span>
                                        <span class="text-[9px] text-slate-500 font-bold ml-1 uppercase">XAF</span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 text-xs text-center">
                                        {{ $paiement->created_at->format('d M Y') }} <span class="text-slate-600 px-1">&bull;</span> {{ $paiement->created_at->format('H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[9px] font-bold uppercase tracking-wider border
                                            {{ $paiement->status === 'confirmed' ? 'bg-emerald-500/5 text-emerald-400 border-emerald-500/20' : 'bg-amber-500/5 text-amber-400 border-amber-500/20 animate-pulse' }}">
                                            {{ $paiement->status === 'confirmed' ? '✓ Validée' : '⚡ En cours' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 max-w-sm mx-auto opacity-40">
                                            <div class="p-3 bg-slate-800 rounded-xl text-slate-400">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest leading-normal">
                                                Aucun flux enregistré sur ce terminal
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- SÉCURITÉ --}}
        <div class="flex flex-col sm:flex-row gap-4 items-center justify-between border-t border-slate-800/60 pt-6 opacity-50">
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Chiffrement de bout en bout AES-256</p>
            </div>
            <p class="text-[9px] font-black text-slate-600 uppercase tracking-widest">Digital Banking Core v1.0</p>
        </div>
    </div>
</x-app-layout>