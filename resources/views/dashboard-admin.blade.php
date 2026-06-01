<x-app-layout>
    <div class="max-w-[1600px] mx-auto py-12 px-4 sm:px-6 lg:px-8 space-y-12">

        {{-- HEADER SECTION --}}
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 border-b border-slate-800 pb-10 relative">
            <div class="relative">
                {{-- Effet de lueur derrière le titre --}}
                <div class="absolute -left-10 -top-10 w-32 h-32 bg-rose-600/10 rounded-full blur-[60px] pointer-events-none"></div>
                
                <h1 class="text-4xl lg:text-5xl font-black text-white tracking-tight uppercase font-lexend relative">
                    Control <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-500 to-red-600 drop-shadow-[0_0_20px_rgba(225,29,72,0.2)]">Center</span>
                </h1>
                <div class="flex items-center gap-3 mt-3 relative">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse shadow-[0_0_10px_rgba(225,29,72,0.6)]"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600/40"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600/10"></span>
                    </div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">System Intelligence & Management</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4 w-full lg:w-auto">
                {{-- LIEN AUDIT DOSSIERS --}}
                <a href="{{ route('cases.index') }}" class="group relative overflow-hidden flex-1 lg:flex-initial inline-flex items-center justify-center gap-3 bg-slate-900 border border-slate-800 hover:border-rose-500/40 text-white px-8 py-5 rounded-xl text-xs font-black uppercase tracking-widest transition-all duration-300 hover:-translate-y-0.5">
                    <div class="absolute inset-0 bg-rose-600 translate-y-[102%] group-hover:translate-y-0 transition-transform duration-300"></div>
                    <span class="relative flex items-center gap-3 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4 text-rose-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Audit Dossiers
                    </span>
                </a>

                {{-- LIEN GESTION UTILISATEURS --}}
                <a href="{{ route('admin.users.index') }}" class="flex-1 lg:flex-initial inline-flex items-center justify-center gap-3 bg-white hover:bg-slate-100 text-slate-950 px-8 py-5 rounded-xl text-xs font-black uppercase tracking-widest transition-all duration-300 shadow-xl hover:-translate-y-0.5">
                    <svg class="w-4 h-4 text-slate-900" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    Gestion Utilisateurs
                </a>
            </div>
        </div>

        {{-- MAIN STATS GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            
            {{-- Carte 1 : Utilisateurs Totaux --}}
            <a href="{{ route('admin.users.index') }}" class="group relative bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-8 rounded-3xl transition-all duration-300 hover:border-rose-500/40 hover:shadow-2xl hover:shadow-rose-500/5 overflow-hidden block">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider font-lexend group-hover:text-rose-400 transition-colors">Base Utilisateurs</span>
                    <div class="p-2 bg-slate-800 rounded-lg text-slate-400 group-hover:text-rose-400 group-hover:bg-rose-500/10 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-3 mb-4">
                    <span class="text-6xl lg:text-7xl font-black text-white tracking-tight font-lexend leading-none">{{ $totalUsers ?? '0' }}</span>
                    <span class="text-rose-500 font-black uppercase text-[10px] tracking-widest bg-rose-500/10 border border-rose-500/20 px-2 py-0.5 rounded animate-pulse">Live</span>
                </div>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-wider flex items-center gap-1 group-hover:text-slate-400 transition-colors">
                    Consulter le répertoire 
                    <span class="inline-block transition-transform group-hover:translate-x-1">&rarr;</span>
                </p>
            </a>

            {{-- Carte 2 : CA Global --}}
            <div class="relative group bg-gradient-to-b from-slate-900/80 to-slate-900/40 border border-slate-800 p-8 rounded-3xl overflow-hidden transition-all duration-300 hover:border-slate-700">
                {{-- Filigrane décoratif subtil --}}
                <div class="absolute -right-6 -bottom-6 opacity-[0.02] text-white pointer-events-none">
                    <svg class="w-44 h-44" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/>
                    </svg>
                </div>
                
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider font-lexend">Flux Financier</span>
                    <div class="p-2 bg-slate-800 rounded-lg text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <span class="text-4xl lg:text-5xl font-black text-white tracking-tight font-lexend">
                        {{ number_format($globalRevenue ?? 0, 0, ',', ' ') }}
                    </span>
                    <span class="text-sm font-black text-slate-500 tracking-wider ml-1">XAF</span>
                </div>
                
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-500">
                    <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                    Revenus Globaux Vérifiés
                </div>
            </div>

            {{-- Carte 3 : Santé Système --}}
            <div class="bg-slate-900/40 border border-slate-800 p-8 rounded-3xl backdrop-blur-md relative overflow-hidden group transition-all duration-300 hover:border-emerald-500/30">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[11px] font-black text-emerald-400 uppercase tracking-wider font-lexend">Status Monitor</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.4)]"></span>
                </div>
                
                <div class="space-y-4">
                    {{-- Ligne 1 : Base de données --}}
                    <div class="flex justify-between items-center bg-slate-950/40 p-3.5 rounded-xl border border-slate-800/50">
                        <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Main Database</span>
                        <div class="flex items-center gap-2">
                            <span class="text-[9px] font-black uppercase text-emerald-500">Optimized</span>
                            <div class="flex gap-0.5">
                                <div class="w-0.5 h-2.5 bg-emerald-500 rounded-full"></div>
                                <div class="w-0.5 h-2.5 bg-emerald-500 rounded-full"></div>
                                <div class="w-0.5 h-2.5 bg-slate-700 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Ligne 2 : Passerelle API --}}
                    <div class="flex justify-between items-center bg-slate-950/40 p-3.5 rounded-xl border border-slate-800/50">
                        <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">API Gateway</span>
                        <div class="flex items-center gap-2">
                            <span class="text-[9px] font-black uppercase text-emerald-500">Active</span>
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                        </div>
                    </div>
                    
                    {{-- Ligne 3 : Assets Cloud --}}
                    <div class="flex justify-between items-center px-1 pt-1">
                        <span class="text-[10px] font-bold uppercase text-slate-500 tracking-wider">Cloud Assets</span>
                        <span class="text-[10px] font-black text-indigo-400 uppercase tracking-wider">98% Avail.</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- FOOTER / VERSIONING --}}
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-8 border-t border-slate-800/60">
            <p class="text-[9px] font-black text-slate-600 uppercase tracking-[0.4em]">System Core v4.2.0</p>
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2">
                <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest flex items-center gap-1.5">
                    <svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Encrypted Connection
                </span>
                <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Server: Cameroon-Central-01</span>
            </div>
        </div>
    </div>
</x-app-layout>