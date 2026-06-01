<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#020617] p-6 selection:bg-indigo-500/30">
        <div class="w-full max-w-xl">
            {{-- HEADER --}}
            <div class="text-center mb-8">
                <h1 class="text-4xl font-black text-white tracking-tight uppercase font-lexend">Nouvelle <span class="text-indigo-500">Entité</span></h1>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mt-3">Définition des privilèges d'accès</p>
            </div>

            {{-- Initialisation de l'état Alpine.js sur le formulaire --}}
            <form method="POST" action="{{ route('register') }}" 
                  x-data="{ role: 'client' }" 
                  class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5 bg-slate-900/20 p-6 sm:p-8 rounded-3xl border border-slate-800/50 backdrop-blur-sm">
                @csrf
                
                {{-- Nom --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 ml-1">Nom de l'Entité / Cabinet</label>
                    <input type="text" name="name" :value="old('name')" required 
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-5 py-4 text-white font-bold transition-all placeholder:text-slate-700 focus:ring-0" 
                        placeholder="Ex: Me. Christian Kamga">
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-[9px] font-black text-rose-500 uppercase px-1" />
                </div>

                {{-- Email --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 ml-1">Adresse de Communication</label>
                    <input type="email" name="email" :value="old('email')" required 
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-5 py-4 text-white font-bold transition-all placeholder:text-slate-700 focus:ring-0" 
                        placeholder="nom@domaine.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-[9px] font-black text-rose-500 uppercase px-1" />
                </div>

                {{-- SÉLECTEUR DE RÔLE --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-indigo-400 uppercase tracking-wider mb-2 ml-1">Type de Privilèges</label>
                    <div class="relative group">
                        {{-- Liaison de la valeur à la variable Alpine.js avec x-model --}}
                        <select name="role" x-model="role" required 
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-5 py-4 text-white font-bold transition-all focus:ring-0 appearance-none cursor-pointer text-sm">
                            <option value="client" class="bg-[#020617]">S'enregistrer comme : CLIENT (Bénéficiaire)</option>
                            <option value="avocat" class="bg-[#020617]">S'enregistrer comme : AVOCAT (Praticien)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-5 pointer-events-none text-indigo-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- CHAMP REQUIS COMPLÉMENTAIRE : MOTIF DE L'INSCRIPTION POUR LE CLIENT --}}
                <div class="md:col-span-2" x-show="role === 'client'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 ml-1">Objet principal ou motif de l'inscription</label>
                    <textarea name="registration_reason" :required="role === 'client'" rows="3"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-5 py-3.5 text-white font-medium text-sm transition-all placeholder:text-slate-700 focus:ring-0 resize-none" 
                        placeholder="Ex: Litige foncier commercial, rédaction de contrats d'entreprise, assistance conseil juridique..."></textarea>
                    <x-input-error :messages="$errors->get('registration_reason')" class="mt-1 text-[9px] font-black text-rose-500 uppercase px-1" />
                </div>

                {{-- Password --}}
                <div class="col-span-1">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 ml-1">Clé de Sécurité</label>
                    <input type="password" name="password" required 
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-5 py-4 text-white font-bold transition-all focus:ring-0" 
                        placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-[9px] font-black text-rose-500 uppercase px-1" />
                </div>

                {{-- Confirm Password --}}
                <div class="col-span-1">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 ml-1">Confirmation</label>
                    <input type="password" name="password_confirmation" required 
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-5 py-4 text-white font-bold transition-all focus:ring-0" 
                        placeholder="••••••••">
                </div>

                {{-- Submit --}}
                <div class="md:col-span-2 mt-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase py-4.5 rounded-xl shadow-xl shadow-indigo-950/50 transition-all tracking-widest hover:-translate-y-0.5">
                        Générer mon Identité
                    </button>
                </div>
            </form>

            <p class="text-center mt-8 text-[10px] font-black text-slate-600 uppercase tracking-widest">
                Déjà identifié ? <a href="{{ route('login') }}" class="text-indigo-500 underline decoration-2 underline-offset-4 hover:text-indigo-400 transition-colors">Ouvrir la session</a>
            </p>
        </div>
    </div>
</x-guest-layout>