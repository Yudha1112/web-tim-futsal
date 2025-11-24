<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Jadwal Pertandingan') }}
            </h2>
            <div class="flex space-x-2">
                <!-- Tombol Export CSV -->
                <a href="{{ route('games.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700">
                    Download CSV
                </a>
                
                <!-- Tombol Buat Jadwal (Hanya Admin) -->
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('games.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                        + Buat Jadwal
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4 border border-green-400">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal / Jam</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Match</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            @if(auth()->user()->role === 'admin')
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($games as $game)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div>{{ $game->match_date->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $game->match_date->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center space-x-4">
                                        <!-- Home Team -->
                                        <div class="text-right w-1/3">
                                            <div class="font-bold text-gray-900">{{ $game->homeTeam->name }}</div>
                                        </div>
                                        
                                        <!-- Score -->
                                        <div class="bg-gray-100 px-3 py-1 rounded font-mono font-bold text-lg">
                                            {{ $game->score_home }} - {{ $game->score_away }}
                                        </div>

                                        <!-- Away Team -->
                                        <div class="text-left w-1/3">
                                            <div class="font-bold text-gray-900">{{ $game->awayTeam->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">
                                    {{ $game->location }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($game->status == 'scheduled')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Terjadwal</span>
                                    @elseif($game->status == 'ongoing')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Berlangsung</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Selesai</span>
                                    @endif
                                </td>
                                
                                @if(auth()->user()->role === 'admin')
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <a href="{{ route('games.edit', $game->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Update Skor</a>
                                        
                                        <form action="{{ route('games.destroy', $game->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 hover:text-red-900">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4">
                    {{ $games->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>