<x-app-layout>
    {{-- Conteneur Principal : On utilise h-screen avec un offset minimal --}}
    <div class="max-w-[1700px] mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        
        {{-- En-tête épuré pour maximiser l'espace utile --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-800 pb-4">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-950/50">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-black text-white uppercase tracking-tight font-lexend leading-none">Cabinet Virtuel</h2>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-1">Session de consultation sécurisée</p>
                </div>
            </div>
            
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-[10px] font-black text-slate-400 hover:text-white uppercase tracking-widest transition-colors group">
                <span class="inline-block transition-transform group-hover:-translate-x-1">&larr;</span> 
                Quitter la salle
            </a>
        </div>

        {{-- Frame Vidéo Plein Écran (Hauteur optimisée) --}}
        <div class="relative w-full h-[70vh] sm:h-[76vh] bg-slate-950 rounded-3xl overflow-hidden border border-slate-800 shadow-2xl shadow-black/80 group">
            
            {{-- Effet de bordure lumineuse subtile au survol --}}
            <div class="absolute inset-0 border border-indigo-500/10 rounded-3xl pointer-events-none group-hover:border-indigo-500/30 transition-colors z-20"></div>

            {{-- Iframe Jitsi --}}
            <iframe 
                src="https://meet.jit.si/LegalPlatform_Session_{{ Auth::user()->id }}#config.disableDeepLinking=true&interfaceConfig.TOOLBAR_BUTTONS=['microphone','camera','fullscreen','hangup','chat','settings']" 
                allow="camera; microphone; fullscreen; display-capture; autoplay" 
                class="w-full h-full border-none relative z-10 bg-slate-950">
            </iframe>
            
            {{-- Indicateur de statut flottant --}}
            <div class="absolute top-4 right-4 z-30 pointer-events-none">
                <div class="bg-slate-950/80 backdrop-blur-md border border-slate-800 px-4 py-2 rounded-xl flex items-center gap-2.5 shadow-xl">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[9px] font-black text-emerald-400 uppercase tracking-wider font-lexend">Signal Chiffré</span>
                </div>
            </div>

            {{-- Métadonnées flottantes (Visibles au survol global) --}}
            <div class="absolute bottom-6 left-6 z-30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none hidden sm:block">
                <p class="text-[10px] font-mono text-slate-500 bg-slate-950/40 backdrop-blur-sm px-3 py-1.5 rounded-lg border border-slate-900">
                    ID : SEC-{{ Auth::user()->id }}-{{ date('Y') }}
                </p>
            </div>
        </div>

        {{-- Notes d'assistance utilisateur --}}
        <div class="flex items-center justify-center gap-2 text-center pt-2 opacity-60">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-[10px] font-medium text-slate-400">
                Veuillez autoriser l'accès à votre caméra et votre microphone depuis votre navigateur si vous y êtes invité.
            </p>
        </div>
    </div>
</x-app-layout>