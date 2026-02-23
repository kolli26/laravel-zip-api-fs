<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Városok
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between pb-2 border-b border-gray-100">
                        <p class="text-sm text-gray-600">Városok listázása és kezelése.</p>

                        @auth
                            <a href="{{ route('cities.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">Új város</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">Bejelentkezés módosításhoz</a>
                        @endauth
                    </div>

                    <form method="GET" action="{{ route('cities.index') }}" class="flex flex-row sm:flex-row sm:flex-wrap gap-3 items-end">
                        <div class="w-full sm:w-96">
                            <x-input-label for="search" value="Keresés (város vagy megye)" />
                            <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="$search" />
                        </div>
                        <x-primary-button>Keresés</x-primary-button>
                        <a href="{{ route('cities.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">Törlés</a>
                    </form>

                    <div class="flex flex-wrap gap-2 items-start">
                        <a href="{{ route('cities.export.csv', ['search' => $search]) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">CSV export</a>
                        <a href="{{ route('cities.export.pdf', ['search' => $search]) }}" class="inline-flex items-center px-4 py-2 bg-rose-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-rose-700">PDF export</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Város</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Megye</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Irányítószámok száma</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Műveletek</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($cities as $city)
                                    <tr>
                                        <td class="px-4 py-2">{{ $city->name }}</td>
                                        <td class="px-4 py-2">{{ $city->county?->name ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $city->zip_codes_count }}</td>
                                        <td class="px-4 py-2 text-right space-x-2">
                                            @auth
                                                <a href="{{ route('cities.edit', $city) }}" class="text-indigo-600 hover:text-indigo-900">Szerkesztés</a>
                                                <form method="POST" action="{{ route('cities.destroy', $city) }}" class="inline" onsubmit="return confirm('Biztosan törlöd ezt a várost?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Törlés</button>
                                                </form>
                                            @endauth
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">Nincs találat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $cities->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
