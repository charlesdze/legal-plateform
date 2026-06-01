<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LegalConsult | Expertise Juridique Premium</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Lexend:wght@300;600;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-lexend { font-family: 'Lexend', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px); }
        
        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(1.05); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-hero { animation: fadeInScale 1.5s ease-out forwards; }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900 overflow-x-hidden">

    <nav class="fixed w-full z-[100] glass border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 bg-gradient-to-br from-indigo-600 to-blue-700 rounded-xl flex items-center justify-center text-white font-black shadow-xl shadow-indigo-200">
                        LC
                    </div>
                    <span class="font-lexend text-2xl font-black tracking-tighter uppercase">
                        Legal<span class="text-indigo-600">Consult</span>
                    </span>
                </div>

                <div class="flex items-center gap-8">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-[11px] font-black text-slate-800 hover:text-indigo-600 transition uppercase tracking-[0.2em]">Tableau de bord</a>
                        @else
                            <a href="{{ route('login') }}" class="text-[11px] font-black text-slate-800 hover:text-indigo-600 transition uppercase tracking-[0.2em]">Connexion</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-slate-900 text-white text-[10px] font-black px-7 py-3.5 rounded-full shadow-2xl hover:bg-indigo-600 hover:-translate-y-0.5 transition-all uppercase tracking-[0.2em]">
                                    S'inscrire
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <section class="relative min-h-screen flex items-center overflow-hidden bg-slate-900">
        <div class="absolute inset-0 z-0">
            {{-- Image Hero d'origine --}}
            <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f" 
                 class="w-full h-full object-cover opacity-40 animate-hero" alt="Expert Juridique">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full pt-20">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-indigo-500/10 border border-indigo-500/20 mb-8 backdrop-blur-md">
                    <span class="flex h-2 w-2 rounded-full bg-indigo-400 animate-pulse"></span>
                    <span class="text-[10px] font-black text-indigo-300 uppercase tracking-[0.3em]">Plateforme Certifiée 2026</span>
                </div>
                
                <h1 class="font-lexend text-6xl lg:text-8xl font-extrabold text-white leading-[0.95] mb-8 tracking-tighter">
                    Le droit, <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-blue-400 italic">augmenté.</span>
                </h1>
                
                <p class="text-xl text-slate-300 mb-12 leading-relaxed max-w-xl font-light">
                    Accédez instantanément aux meilleurs experts juridiques. Une gestion de dossiers intelligente, sécurisée et 100% digitale.
                </p>

                <div class="flex flex-col sm:flex-row gap-6">
                    <a href="{{ route('register') }}" class="group relative bg-indigo-600 text-white px-10 py-5 rounded-2xl text-xs font-black transition-all hover:bg-indigo-500 shadow-[0_20px_50px_rgba(79,70,229,0.3)] text-center uppercase tracking-[0.2em]">
                        Démarrer maintenant
                        <span class="inline-block ml-2 group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    <a href="#services" class="group bg-white/5 backdrop-blur-md border border-white/10 text-white px-10 py-5 rounded-2xl text-xs font-black hover:bg-white/10 transition-all text-center uppercase tracking-[0.2em]">
                        Explorer les services
                    </a>
                </div>

                <div class="mt-20 grid grid-cols-2 sm:grid-cols-3 gap-12 border-t border-white/10 pt-10">
                    <div>
                        <p class="text-3xl font-black text-white font-lexend">1.2k+</p>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-1">Avocats Partenaires</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-white font-lexend">99.9%</p>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-1">Sécurité Cloud</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-32 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-20 max-w-3xl mx-auto">
                <h2 class="font-lexend text-4xl lg:text-5xl font-black text-slate-900 tracking-tighter mb-4">
                    Une infrastructure pensée pour <span class="text-indigo-600">votre succès</span>.
                </h2>
                <p class="text-slate-500 font-medium">La technologie au service de l'expertise juridique.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                
                {{-- Service 1 : Visio Premium (Écran / Abstrait technologique bleu) --}}
                <div class="group relative bg-slate-900 rounded-[3rem] shadow-2xl shadow-slate-300 overflow-hidden min-h-[400px] flex flex-col justify-end p-10 hover:-translate-y-4 transition-all duration-500">
                    <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe" 
                         alt="Visio Technologie" 
                         class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-transparent"></div>
                    
                    <div class="relative z-10 text-white">
                        <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mb-6 border border-white/10 group-hover:rotate-12 transition-transform">
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="font-lexend text-2xl font-extrabold mb-3">Visio Premium</h3>
                        <p class="text-slate-300 text-sm leading-relaxed font-medium">Consultations cryptées de bout en bout avec les meilleurs barreaux, sans déplacement.</p>
                    </div>
                </div>

                {{-- Service 2 : Smart Vault (Serveurs / Réseau de données) --}}
                <div class="group relative bg-slate-900 rounded-[3rem] shadow-2xl shadow-slate-300 overflow-hidden min-h-[400px] flex flex-col justify-end p-10 hover:-translate-y-4 transition-all duration-500">
                    <img src="https://images.unsplash.com/photo-1600132806370-bf17e65e942f" 
                         alt="Coffre-fort Numérique" 
                         class="absolute inset-0 w-full h-full object-cover opacity-35 group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-transparent"></div>
                    
                    <div class="relative z-10 text-white">
                        <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mb-6 border border-white/10 group-hover:rotate-12 transition-transform">
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="font-lexend text-2xl font-extrabold mb-3">Smart Vault</h3>
                        <p class="text-slate-300 text-sm leading-relaxed font-medium">Coffre-fort numérique ultra-sécurisé pour stocker et partager vos pièces sensibles.</p>
                    </div>
                </div>

                {{-- Service 3 : Paiement Local (NOUVELLE IMAGE : Carte bancaire / Transactions numériques sécurisées) --}}
                <div class="group relative bg-slate-900 rounded-[3rem] shadow-2xl shadow-slate-300 overflow-hidden min-h-[400px] flex flex-col justify-end p-10 hover:-translate-y-4 transition-all duration-500">
                    <img src="https://images.unsplash.com/photo-1559526324-4b87b5e36e44" 
                         alt="Paiement Électronique Sécurisé" 
                         class="absolute inset-0 w-full h-full object-cover opacity-35 group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-transparent"></div>
                    
                    <div class="relative z-10 text-white">
                        <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mb-6 border border-white/10 group-hover:rotate-12 transition-transform">
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="font-lexend text-2xl font-extrabold mb-3">Paiement Local</h3>
                        <p class="text-slate-300 text-sm leading-relaxed font-medium">Réglez vos honoraires instantanément via Mobile Money (Momo/OM) ou carte bancaire.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="py-20 bg-slate-950">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="h-14 w-14 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-black mx-auto mb-8 shadow-2xl shadow-indigo-500/20">LC</div>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.5em] mb-4">
                &copy; 2026 LegalConsult — Un produit de <span class="text-white">Infinity of Solutions</span>
            </p>
            <div class="flex justify-center gap-8">
                <a href="#" class="text-slate-600 hover:text-white text-[10px] font-bold uppercase tracking-widest transition">Mentions Légales</a>
                <a href="#" class="text-slate-600 hover:text-white text-[10px] font-bold uppercase tracking-widest transition">Confidentialité</a>
            </div>
        </div>
    </footer>

</body>
</html>