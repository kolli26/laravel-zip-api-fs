<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Irányítószám szerkesztése
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('zip-codes.update', $zipCode) }}" class="p-6 space-y-4" x-data="{ countyId: '{{ old('county_id', $zipCode->city?->county_id) }}' }">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="zip_code" value="Irányítószám" />
                        <x-text-input id="zip_code" name="zip_code" type="text" class="mt-1 block w-full" :value="old('zip_code', $zipCode->zip_code)" required />
                        <x-input-error :messages="$errors->get('zip_code')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="county_id" value="Megye" />
                        <select id="county_id" name="county_id" x-model="countyId" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Összes megye</option>
                            @foreach ($counties as $county)
                                <option value="{{ $county->id }}" @selected((string) old('county_id', $zipCode->city?->county_id) === (string) $county->id)>{{ $county->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Tipp: a listában gépelve gyorsan kereshetsz.</p>
                        <x-input-error :messages="$errors->get('county_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="city_id" value="Város" />
                        <select id="city_id" name="city_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">Válassz várost</option>
                            @foreach ($cities as $city)
                                <option
                                    value="{{ $city->id }}"
                                    data-county-id="{{ $city->county_id ?? '' }}"
                                    x-bind:hidden="countyId && String(countyId) !== String($el.dataset.countyId)"
                                    @selected((string) old('city_id', $zipCode->city_id) === (string) $city->id)
                                >
                                    {{ $city->name }} @if ($city->county?->name) ({{ $city->county->name }}) @endif
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Tipp: a listában gépelve gyorsan kereshetsz.</p>
                        <x-input-error :messages="$errors->get('city_id')" class="mt-2" />
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button>Mentés</x-primary-button>
                        <a href="{{ route('zip-codes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">Vissza</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
