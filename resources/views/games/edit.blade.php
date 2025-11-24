<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Skor Pertandingan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="text-center mb-6 border-b pb-4">
                    <h3 class="text-lg font-bold">{{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }}</h3>
                    <p class="text-gray-500">{{ $game->match_date->format('d M Y, H:i') }} di {{ $game->location }}</p>
                </div>

                <form action="{{ route('games.update', $game->id) }}" method="POST">
                    @csrf @method('PUT')

                    <!-- Wajib kirim ulang data ini karena validasi require -->
                    <input type="hidden" name="match_date" value="{{ $game->match_date }}">
                    <input type="hidden" name="location" value="{{ $game->location }}">

                    <div class="grid grid-cols-2 gap-8 mb-6">
                        <div class="text-center">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Skor {{ $game->homeTeam->name }}</label>
                            <input type="number" name="score_home" value="{{ $game->score_home }}" class="w-20 text-center text-2xl font-bold border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div class="text-center">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Skor {{ $game->awayTeam->name }}</label>
                            <input type="number" name="score_away" value="{{ $game->score_away }}" class="w-20 text-center text-2xl font-bold border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700">Status Pertandingan</label>
                        <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="scheduled" {{ $game->status == 'scheduled' ? 'selected' : '' }}>Terjadwal (Belum Main)</option>
                            <option value="ongoing" {{ $game->status == 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung</option>
                            <option value="finished" {{ $game->status == 'finished' ? 'selected' : '' }}>Selesai (Final Score)</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            Simpan Skor Akhir
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>