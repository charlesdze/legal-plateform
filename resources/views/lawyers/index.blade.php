<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Annuaire des Avocats') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($lawyers as $lawyer)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-indigo-500">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                    {{ substr($lawyer->user->name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-bold">{{ $lawyer->user->name }}</h3>
                                    <p class="text-sm text-indigo-600 font-medium">{{ $lawyer->specialty }}</p>
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                                {{ $lawyer->bio }}
                            </p>
                            <div class="flex justify-between items-center border-t pt-4">
                                <span class="text-lg font-bold text-gray-800">{{ number_format($lawyer->consultation_fee, 0, ',', ' ') }} FCFA</span>
                                <a href="{{ route('lawyers.show', $lawyer->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
                                    Voir Profil
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $lawyers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>