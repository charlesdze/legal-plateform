<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LegalPlatform - Console</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#020617] text-slate-300 antialiased">
    <div class="relative flex min-h-screen">
        {{-- SIDEBAR --}}
        <aside class="w-72 border-r border-slate-800/60 bg-[#020617] p-8 sticky top-0 h-screen">
            <div class="flex items-center gap-3 mb-12">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-black text-white shadow-lg shadow-indigo-500/20">L</div>
                <span class="text-xl font-black text-white tracking-tighter uppercase italic">Legal<span class="text-indigo-500">Platform</span></span>
            </div>
            
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-indigo-600/10 border-indigo-500/20 text-indigo-400' : 'text-slate-500 hover:text-white border-transparent' }} flex items-center gap-4 px-4 py-3 border rounded-2xl font-bold text-sm italic transition-all">
                    Dashboard
                </a>
                <a href="{{ route('cases.index') }}" class="{{ request()->routeIs('cases.*') ? 'bg-indigo-600/10 border-indigo-500/20 text-indigo-400' : 'text-slate-500 hover:text-white border-transparent' }} flex items-center gap-4 px-4 py-3 border rounded-2xl font-bold text-sm italic transition-all">
                    Mes Dossiers
                </a>
                {{-- Lien spécifique Admin --}}
                @if(Auth::user()->role === 'admin')
                    <a href="#" class="flex items-center gap-4 px-4 py-3 text-rose-500/60 hover:text-rose-400 rounded-2xl font-bold text-sm italic transition-all">
                        Gestion Utilisateurs
                    </a>
                @endif
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col">
            {{-- HEADER --}}
            <header class="h-24 flex items-center justify-between px-10 border-b border-slate-800/40">
                <p class="text-slate-600 text-[10px] font-black uppercase tracking-[0.4em] italic">System Status: Active</p>

                {{-- DROPDOWN PROFIL ADAPTATIF --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="group flex items-center gap-4 bg-slate-900/50 border border-slate-800 p-1.5 pr-5 rounded-2xl hover:border-indigo-500 transition-all">
                        <div class="w-10 h-10 rounded-xl {{ Auth::user()->role === 'admin' ? 'bg-rose-600' : 'bg-indigo-600' }} flex items-center justify-center font-black text-white shadow-lg">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-left">
                            <span class="text-[9px] text-slate-500 font-black uppercase italic leading-none">Mon Espace</span>
                            <p class="text-xs font-black text-white uppercase tracking-tight">{{ Auth::user()->name }}</p>
                        </div>
                    </button>

                    {{-- MENU DÉROULANT --}}
                    <div x-show="open" 
                         @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-200"
                         class="absolute right-0 mt-4 w-72 bg-[#020617] border border-slate-800 rounded-[2rem] shadow-2xl p-8 z-50">
                        
                        {{-- 1. CAS ADMIN --}}
                        @if(Auth::user()->role === 'admin')
                            <div class="mb-6">
                                <p class="text-[10px] font-black text-rose-500 uppercase italic mb-2 tracking-widest">Niveau d'accès</p>
                                <p class="text-white font-bold text-sm uppercase italic">Super Administrateur</p>
                            </div>
                            <div class="mb-8">
                                <p class="text-[10px] font-black text-rose-500 uppercase italic mb-3 tracking-widest">Sécurité Système</p>
                                <span class="text-[8px] bg-rose-500/10 text-rose-500 px-3 py-1 rounded-full border border-rose-500/20 uppercase font-black italic">Accès Total</span>
                            </div>

                        {{-- 2. CAS CLIENT --}}
                        @elseif(Auth::user()->role === 'client')
                            <div class="mb-6">
                                <p class="text-[10px] font-black text-indigo-500 uppercase italic mb-2 tracking-widest">Type de Compte</p>
                                <p class="text-white font-bold text-sm uppercase italic">Client Privé</p>
                            </div>
                            <div class="mb-8">
                                <p class="text-[10px] font-black text-indigo-500 uppercase italic mb-3 tracking-widest">Vérification KYC</p>
                                <span class="text-[8px] bg-emerald-500/10 text-emerald-500 px-3 py-1 rounded-full border border-emerald-500/20 uppercase font-black italic">Identité Validée</span>
                            </div>

                        {{-- 3. CAS AVOCAT (Défaut) --}}
                        @else
                            <div class="mb-6">
                                <p class="text-[10px] font-black text-indigo-500 uppercase italic mb-2 tracking-widest">Fonction</p>
                                <p class="text-white font-bold text-sm uppercase italic">{{ Auth::user()->fonction ?? 'Avocat au Barreau' }}</p>
                            </div>
                            <div class="mb-8">
                                <p class="text-[10px] font-black text-indigo-500 uppercase italic mb-3 tracking-widest">Spécialité</p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="text-[8px] bg-slate-900 text-slate-400 px-3 py-1 rounded-full border border-slate-800 uppercase font-black italic">Droit Civil</span>
                                </div>
                            </div>
                        @endif

                        {{-- ACTIONS COMMUNES --}}
                        <div class="space-y-4 border-t border-slate-800 pt-6">
                            <a href="{{ route('profile.edit') }}" class="flex items-center justify-between text-[10px] font-black text-slate-400 hover:text-indigo-400 uppercase italic transition-colors group">
                                Paramètres Profil
                                <svg class="w-3 h-3 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left text-[10px] font-black text-rose-500 hover:text-rose-400 uppercase italic transition-colors">
                                    Déconnexion sécurisée
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- CONTENU DYNAMIQUE --}}
            <main class="p-12">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>