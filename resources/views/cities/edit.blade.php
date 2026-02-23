<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Város szerkesztése
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('cities.update', $city) }}" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Város neve" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $city->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="county_id" value="Megye" />
                        <select id="county_id" name="county_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Nincs megadva</option>
                            @foreach ($counties as $county)
                                <option value="{{ $county->id }}" @selected((string) old('county_id', $city->county_id) === (string) $county->id)>{{ $county->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('county_id')" class="mt-2" />
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button>Mentés</x-primary-button>
                        <a href="{{ route('cities.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">Vissza</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
