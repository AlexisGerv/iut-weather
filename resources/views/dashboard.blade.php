<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Météo
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-6">
                    <form method="POST" action="{{ route('geocode') }}">
                        @csrf
                        <x-input-label for="place" value="Nom de la ville" />
                        <x-text-input id="place" name="place" type="text" :value="old('place')" />
                        @error('place')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <label>
                            <input type="checkbox" name="link" value="1">
                            Ajouter aussi à mes villes
                        </label>

                        <x-primary-button>Rechercher</x-primary-button>
                    </form>

                    <div>
                        <h3 class="text-lg font-semibold">Mes villes</h3>
                        <ul>
                            @forelse ($places as $savedPlace)
                                <li>
                                    <a href="{{ route('weather', ['place' => $savedPlace]) }}" class="text-blue-600 underline">{{ $savedPlace->name }}</a>
                                </li>
                            @empty
                                <li>Aucune ville enregistrée pour l'instant.</li>
                            @endforelse
                        </ul>
                    </div>

                    @if ($place)
                        <h3 class="text-lg font-semibold">{{ $place->name }}</h3>

                        <form method="POST" action="{{ route($place->pivot ? 'places.dissociate' : 'places.associate', ['place' => $place]) }}">
                            @csrf
                            @if($place->pivot)
                                @method('DELETE')
                            @endif
                            <x-primary-button>
                                {{ $place->pivot ? 'Retirer de mes villes' : 'Ajouter à mes villes' }}
                            </x-primary-button>
                        </form>

                        <h4 class="font-semibold">Météo actuelle</h4>
                        <p>{{ $weather['weather'][0]['description'] }}</p>
                        <ul>
                            <li>Température : {{ round($weather['main']['temp']) }} °C (ressenti {{ round($weather['main']['feels_like']) }} °C)</li>
                            <li>Humidité : {{ $weather['main']['humidity'] }} %</li>
                            <li>Vent : {{ $weather['wind']['speed'] }} m/s</li>
                        </ul>

                        <h4 class="font-semibold">Prévisions sur 5 jours (toutes les 3 heures, heure UTC)</h4>
                        <ul>
                            @foreach ($forecast['list'] as $item)
                                <li>{{ $item['dt_txt'] }} : {{ round($item['main']['temp']) }} °C, {{ $item['weather'][0]['description'] }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>Aucune ville sélectionnée. Recherchez une ville avec le formulaire.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
