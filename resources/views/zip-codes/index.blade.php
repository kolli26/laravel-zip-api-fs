<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Irányítószámok kezelése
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
                        <p class="text-sm text-gray-600">Keresés, export és irányítószám kezelés egy helyen.</p>

                        @auth
                            <a href="{{ route('zip-codes.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">Új irányítószám létrehozása</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">Bejelentkezés új irányítószámhoz</a>
                        @endauth
                    </div>

                    <form method="GET" action="{{ route('zip-codes.index') }}" class="flex flex-row sm:flex-row sm:flex-wrap gap-3 items-end">
                        <div class="w-full sm:w-96">
                            <x-input-label for="search" value="Keresés (irányítószám, város, megye)" />
                            <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="$search" />
                        </div>
                        <x-primary-button>Keresés</x-primary-button>
                        <a href="{{ route('zip-codes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">Törlés</a>
                    </form>

                    <div class="flex flex-wrap gap-2 items-start">
                        <a href="{{ route('zip-codes.export.csv', ['search' => $search]) }}" class="inline-flex self-start items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">CSV export</a>
                        <a href="{{ route('zip-codes.export.pdf', ['search' => $search]) }}" class="inline-flex self-start items-center px-4 py-2 bg-rose-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-rose-700">PDF export</a>
                    </div>

                    <form method="POST" action="{{ route('zip-codes.export.email-pdf') }}" class="border border-indigo-100 rounded-lg overflow-hidden bg-gradient-to-r from-indigo-50/70 to-white">
                        @csrf
                        <input type="hidden" name="search" value="{{ $search }}">

                        <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-indigo-100">
                            <h3 class="text-sm font-semibold text-indigo-900">Export küldése e-mailben</h3>
                            <p class="mt-1 text-xs text-indigo-700/90">
                                A jelenlegi keresési eredményből PDF készül, és csatolmányként elküldjük.
                                @if ($search !== '')
                                    Aktív szűrő: <span class="font-semibold">{{ $search }}</span>
                                @endif
                            </p>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                                <div class="w-full sm:w-96">
                                    <x-input-label for="recipient" value="Címzett e-mail" />
                                    <x-text-input id="recipient" name="recipient" type="email" class="mt-1 block w-full" :value="old('recipient', auth()->user()?->email)" placeholder="pelda@email.hu" required />
                                    <x-input-error :messages="$errors->get('recipient')" class="mt-2" />
                                </div>
                                <x-primary-button>E-mail küldése</x-primary-button>
                            </div>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Irányítószám</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Város</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Megye</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Műveletek</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($zipCodes as $zipCode)
                                    <tr>
                                        <td class="px-4 py-2">{{ $zipCode->zip_code }}</td>
                                        <td class="px-4 py-2">{{ $zipCode->city?->name ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $zipCode->city?->county?->name ?? '-' }}</td>
                                        <td class="px-4 py-2 text-right space-x-2">
                                            @auth
                                                <a href="{{ route('zip-codes.edit', $zipCode) }}" class="text-indigo-600 hover:text-indigo-900">Szerkesztés</a>
                                                <form method="POST" action="{{ route('zip-codes.destroy', $zipCode) }}" class="inline" onsubmit="return confirm('Biztosan törlöd ezt az elemet?')">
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

                    {{ $zipCodes->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
