<x-app-layout>
    <style>
        /* Animation de lueur pour les bordures */
        @keyframes border-glow {
            0% { border-color: #1e293b; box-shadow: 0 0 0px rgba(99, 102, 241, 0); }
            100% { border-color: #6366f1; box-shadow: 0 0 15px rgba(99, 102, 241, 0.3); }
        }

        .sentinel-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.4), rgba(2, 6, 23, 0.8));
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .sentinel-input {
            background: rgba(2, 6, 23, 0.7) !important;
            color: #ffffff !important;
            border: 1px solid #1e293b !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .sentinel-input:focus {
            border-color: #6366f1 !important;
            background: rgba(99, 102, 241, 0.05) !important;
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.15) !important;
            transform: translateY(-2px);
        }

        .input-label {
            text-shadow: 0 0 8px rgba(99, 102, 241, 0.4);
            letter-spacing: 0.15em;
        }
    </style>

    <div class="max-w-4xl mx-auto py-12 px-4">
        {{-- En-tête avec ligne décorative --}}
        <div class="mb-12 relative">
            <div class="absolute -left-4 top-0 w-1 h-full bg-indigo-500 rounded-full shadow-[0_0_15px_rgba(99,102,241,0.8)]"></div>
            <h1 class="text-5xl font-black text-white uppercase tracking-tight leading-none">
                Ouverture <br><span class="text-indigo-500">Dossier Judiciaire</span>
            </h1>
            <p class="text-slate-500 text-[11px] font-black uppercase tracking-widest mt-4 opacity-70">
                Protocol Sentinel • Archive Numérique v2.0
            </p>
        </div>

        {{-- Formulaire --}}
        <form action="{{ route('cases.store') }}" method="POST" 
              x-data={{ "{" }} 
                  selectedClient: '',
                  registrationReason: '',
                  updateReason(e) {
                      const selectedOption = e.target.options[e.target.selectedIndex];
                      this.registrationReason = selectedOption.getAttribute('data-reason') || '';
                  }
              {{ "}" }}
              class="sentinel-card p-6 md:p-12 rounded-[2.5rem] backdrop-blur-2xl space-y-10">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                {{-- ID Registre --}}
                <div class="group">
                    <label class="input-label block text-[10px] font-black text-indigo-400 uppercase mb-4 ml-4">ID Registre</label>
                    <div class="relative">
                        <input type="text" name="reference" value="REF-{{ date('Y') }}-{{ rand(100,999) }}" readonly 
                               class="sentinel-input w-full rounded-2xl px-6 py-4.5 font-mono text-base font-bold opacity-50 cursor-not-allowed border-dashed border-indigo-900/50">
                        <div class="absolute right-6 top-1/2 -translate-y-1/2">
                            <span class="flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Client Selection --}}
                <div class="group">
                    <label class="input-label block text-[10px] font-black text-slate-400 uppercase mb-4 ml-4">Assignation Client</label>
                    <select name="client_id" x-model="selectedClient" @change="updateReason" required 
                            class="sentinel-input w-full rounded-2xl px-6 py-4.5 font-bold appearance-none cursor-pointer text-sm">
                        <option value="" disabled selected>-- Identifier l'entité --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" data-reason="{{ $client->registration_reason }}">{{ strtoupper($client->name) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- BLOC DYNAMIQUE : MOTIF INITIAL DU CLIENT --}}
            <div class="group" x-show="selectedClient && registrationReason" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <label class="input-label block text-[10px] font-black text-amber-400 uppercase mb-4 ml-4">Motif d'inscription formulé par le client</label>
                <div class="relative">
                    <textarea x-text="registrationReason" readonly rows="2"
                              class="sentinel-input w-full rounded-2xl px-6 py-4 font-medium text-sm opacity-70 cursor-not-allowed border-amber-500/20 bg-slate-950/40 resize-none"></textarea>
                </div>
            </div>

            {{-- Titre --}}
            <div class="group">
                <label class="input-label block text-[10px] font-black text-slate-400 uppercase mb-4 ml-4">Objet du Litige</label>
                <div class="relative">
                    <input type="text" name="title" required 
                           class="sentinel-input w-full rounded-2xl px-6 py-4.5 font-bold placeholder-slate-700" 
                           placeholder="Ex: Contentieux Immobilier / Affaire N°..." autocomplete="off">
                </div>
            </div>

            {{-- Description --}}
            <div class="group">
                <label class="input-label block text-[10px] font-black text-slate-400 uppercase mb-4 ml-4">Détails de la Procédure</label>
                <textarea name="description" rows="5" 
                          class="sentinel-input w-full rounded-2xl px-6 py-4 font-medium placeholder-slate-700 resize-none" 
                          placeholder="Saisissez les faits marquants ici..."></textarea>
            </div>

            {{-- Section Bouton Corrigée : Aligné à droite et compact --}}
            <div class="pt-4 flex justify-end">
                <button type="submit" 
                        class="px-8 py-3.5 bg-gradient-to-r from-indigo-600 via-indigo-500 to-indigo-600 bg-[length:200%_auto] hover:bg-right text-white font-black text-[11px] uppercase tracking-[0.2em] rounded-xl transition-all duration-500 hover:shadow-[0_0_25px_rgba(99,102,241,0.4)] hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-3 group">
                    <span>Certifier et Archiver</span>
                    <svg class="w-3.5 h-3.5 text-white transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </form>

        {{-- Footer décoratif --}}
        <div class="mt-8 flex justify-center gap-4 text-[9px] font-bold text-slate-700 uppercase tracking-widest">
            <span>Encodage AES-256</span>
            <span class="text-slate-800">•</span>
            <span>Accès Restreint</span>
            <span class="text-slate-800">•</span>
            <span>Serveur Local</span>
        </div>
    </div>
</x-app-layout>