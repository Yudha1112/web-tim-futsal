<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Jadwal Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul>@foreach ($errors->all() as $error) <li>• {{ $error }}</li> @endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('games.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <!-- Home Team -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Tim Tuan Rumah (Home)</label>
                            <select name="home_team_id" class="w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Away Team -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Tim Tamu (Away)</label>
                            <select name="away_team_id" class="w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Tanggal & Lokasi -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Waktu Kick-off</label>
                        <input type="datetime-local" name="match_date" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Lokasi Lapangan</label>
                        <input type="text" name="location" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: GOR Ciracas" required>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Simpan Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>