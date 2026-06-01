<nav x-data="{ open: false }" class="bg-slate-950/40 border-b border-slate-800/60 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center lg:hidden">
                    <a href="{{ route('dashboard') }}">
                        <div class="h-9 w-9 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-black text-xs">LP</div>
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-slate-700 text-xs font-black uppercase tracking-widest rounded-xl text-slate-400 bg-slate-900/50 hover:text-white transition ease-in-out duration-150 italic">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1 italic text-indigo-500">[{{ Auth::user()->role }}]</div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-slate-900 border border-slate-800 rounded-lg shadow-2xl">
                            <x-dropdown-link :href="route('profile.edit')" class="text-slate-300 hover:bg-indigo-600 hover:text-white font-bold italic">
                                {{ __('Mon Profil') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" class="text-rose-400 hover:bg-rose-600 hover:text-white font-bold italic"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>