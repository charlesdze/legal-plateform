<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#020617] p-6 selection:bg-indigo-500/30">
        <div class="w-full max-w-md">
            {{-- LOGO & HEADER --}}
            <div class="text-center mb-10">
                <div class="inline-flex w-16 h-16 bg-indigo-600 rounded-2xl items-center justify-center font-black text-white text-2xl shadow-[0_0_30px_rgba(79,70,229,0.3)] mb-6 transform -rotate-3">L</div>
                <h1 class="text-4xl font-black text-white tracking-tighter uppercase italic">Console <span class="text-indigo-500 underline decoration-indigo-500/30">Accès</span></h1>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.4em] mt-3 italic opacity-60">Identification biométrique & réseau</p>
            </div>

            {{-- FORMULAIRE --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5 bg-slate-900/10 p-2 rounded-[2.5rem]">
                @csrf

                {{-- Email --}}
                <div class="group">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-6 group-focus-within:text-indigo-400 transition-colors italic">Protocole Email</label>
                    <input type="email" name="email" :value="old('email')" required autofocus 
                        class="w-full bg-slate-900/40 border-slate-800/60 border-2 rounded-2xl px-6 py-4 text-white font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-700" 
                        placeholder="nom@cabinet.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-[9px] font-black uppercase italic text-rose-500 px-4" />
                </div>

                {{-- Password --}}
                <div class="group">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-6 group-focus-within:text-indigo-400 transition-colors italic">Clé de Chiffrement</label>
                    <input type="password" name="password" required 
                        class="w-full bg-slate-900/40 border-slate-800/60 border-2 rounded-2xl px-6 py-4 text-white font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-700" 
                        placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-[9px] font-black uppercase italic text-rose-500 px-4" />
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between px-4 py-2">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-800 bg-slate-900 text-indigo-600 focus:ring-0 focus:ring-offset-0">
                        <span class="text-[9px] font-black text-slate-500 uppercase italic group-hover:text-slate-300 transition-colors">Maintenir la session active</span>
                    </label>
                </div>

                {{-- Action --}}
                <div class="pt-2">
                    <button class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase italic py-5 rounded-2xl shadow-xl shadow-indigo-900/40 transition-all transform active:scale-[0.97] tracking-widest">
                        Initialiser la connexion
                    </button>
                </div>
            </form>

            {{-- Footer --}}
            <div class="mt-10 flex flex-col items-center gap-4">
                <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest">
                    Nouveau sur le réseau ? <a href="{{ route('register') }}" class="text-indigo-500 hover:text-indigo-400 underline decoration-2 underline-offset-4">Créer une entité</a>
                </p>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[9px] font-bold text-slate-700 hover:text-slate-500 uppercase italic transition-colors">Clé perdue ? Récupération →</a>
                @endif
            </div>
        </div>
    </div>
</x-guest-layout>