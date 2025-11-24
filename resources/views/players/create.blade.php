<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pemain Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                
                <!-- Pesan Error jika ada -->
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Pilih Tim (Otomatis kepilih jika Manager) -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Tim</label>
                        <select name="team_id" class="w-full border-gray-300 rounded-md shadow-sm">
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Nama -->
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700">Nama Lengkap</label>
                            <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <!-- Nomor Punggung -->
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700">Nomor Punggung</label>
                            <input type="number" name="number" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                    </div>

                    <!-- Posisi -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Posisi</label>
                        <select name="position" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="GK">GK (Kiper)</option>
                            <option value="Anchor">Anchor</option>
                            <option value="Flank">Flank</option>
                            <option value="Pivot">Pivot</option>
                        </select>
                    </div>

                    <!-- Foto -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Foto Pemain (Opsional)</label>
                        <input type="file" name="photo" class="w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                            Simpan Data
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
