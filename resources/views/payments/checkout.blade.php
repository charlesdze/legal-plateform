<x-app-layout>
    <div class="max-w-4xl mx-auto py-12">
        <div class="bg-slate-900/40 border border-slate-800 rounded-[3rem] overflow-hidden">
            <div class="p-10 border-b border-slate-800 bg-indigo-600/5">
                <p class="text-[10px] font-black text-indigo-500 uppercase italic tracking-[0.3em] mb-2">Transaction Sécurisée</p>
                <h1 class="text-3xl font-black text-white uppercase italic">Règlement des <span class="text-indigo-500">Honoraires</span></h1>
            </div>

            <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-12">
                {{-- Détails du Dossier --}}
                <div class="space-y-6">
                    <div>
                        <p class="text-[10px] font-black text-slate-500 uppercase italic mb-1">Dossier Réf.</p>
                        <p class="text-white font-bold italic uppercase">#{{ $case->reference ?? 'DS-2026-001' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-500 uppercase italic mb-1">Objet du litige</p>
                        <p class="text-slate-300 text-sm font-medium leading-relaxed">{{ $case->title ?? 'Contentieux Immobilier - Dossier Kamstore' }}</p>
                    </div>
                    <div class="pt-6 border-t border-slate-800">
                        <p class="text-[10px] font-black text-slate-500 uppercase italic mb-2">Montant à régler</p>
                        <p class="text-5xl font-black text-white tracking-tighter">250 000 <span class="text-sm text-indigo-500">XAF</span></p>
                    </div>
                </div>

                {{-- Formulaire de Paiement --}}
                <div class="space-y-6">
                    <label class="block group">
                        <p class="text-[10px] font-black text-slate-500 uppercase italic mb-3 ml-2">Méthode de Paiement</p>
                        <div class="grid grid-cols-2 gap-4">
                            <button class="border-2 border-indigo-600 bg-indigo-600/10 p-4 rounded-2xl flex flex-col items-center gap-2">
                                <span class="text-[10px] font-black text-white uppercase italic">Mobile Money</span>
                            </button>
                            <button class="border-2 border-slate-800 bg-slate-900/50 p-4 rounded-2xl flex flex-col items-center gap-2 opacity-50 hover:opacity-100 transition-all">
                                <span class="text-[10px] font-black text-white uppercase italic">Carte Visa</span>
                            </button>
                        </div>
                    </label>

                    <button class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black uppercase italic py-5 rounded-2xl shadow-xl shadow-emerald-900/20 transition-all flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Confirmer le Paiement
                    </button>
                    
                    <p class="text-[8px] text-center text-slate-600 font-bold uppercase italic tracking-widest">
                        Chiffrement AES-256 actif • Certifié par LegalPlatform
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>