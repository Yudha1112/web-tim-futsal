<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $team->name }}
            </h2>
            <a href="{{ route('teams.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- HEADER TIM -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6 flex items-center gap-6">
                @if($team->logo)
                    <img src="{{ asset('storage/' . $team->logo) }}" class="w-24 h-24 rounded-full object-cover border-4 border-gray-100 shadow-sm">
                @else
                    <div class="w-24 h-24 rounded-full bg-blue-600 flex items-center justify-center text-white text-2xl font-bold border-4 border-gray-100 shadow-sm">
                        {{ substr($team->name, 0, 2) }}
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $team->name }}</h1>
                    <p class="text-gray-500 mt-1">Manager: <span class="font-semibold text-blue-600">{{ $team->manager->name }}</span></p>
                    <p class="text-gray-400 text-sm mt-2">{{ $team->description ?? 'Tidak ada deskripsi tim.' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- KOLOM KIRI: DAFTAR PEMAIN -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <h3 class="font-bold text-gray-700">Skuad Pemain</h3>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @forelse($team->players as $player)
                                <li class="px-6 py-3 flex items-center justify-between hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-500 overflow-hidden">
                                            @if($player->photo)
                                                <img src="{{ asset('storage/' . $player->photo) }}" class="w-full h-full object-cover">
                                            @else
                                                {{ $player->number }}
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">{{ $player->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $player->position }}</p>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="px-6 py-4 text-center text-gray-500 text-sm">Belum ada pemain.</li>
                            @endforelse
                        </ul>
                        @if(auth()->id() === $team->manager_id || auth()->user()->role === 'admin')
                            <div class="p-4 bg-gray-50 border-t border-gray-100 text-center">
                                <a href="{{ route('players.create') }}" class="text-sm text-blue-600 font-semibold hover:underline">+ Tambah Pemain</a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- KOLOM KANAN: FORMASI LAPANGAN (TACTICAL BOARD) -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-700">Formasi Lapangan (Starting 5)</h3>
                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">Visualisasi Otomatis</span>
                        </div>

                        <!-- CSS FUTSAL PITCH -->
                        <div class="relative w-full aspect-[2/3] md:aspect-[16/9] bg-green-600 rounded-xl border-4 border-white/20 shadow-inner overflow-hidden select-none">
                            
                            <!-- Pola Rumput (Stripes) -->
                            <div class="absolute inset-0 opacity-10" 
                                 style="background-image: repeating-linear-gradient(0deg, transparent, transparent 20px, #000 20px, #000 40px);">
                            </div>

                            <!-- Garis Lapangan -->
                            <!-- Center Line -->
                            <div class="absolute top-1/2 left-0 right-0 h-0.5 bg-white/60 md:w-0.5 md:h-full md:top-0 md:left-1/2"></div>
                            <!-- Center Circle -->
                            <div class="absolute top-1/2 left-1/2 w-24 h-24 border-2 border-white/60 rounded-full transform -translate-x-1/2 -translate-y-1/2"></div>
                            
                            <!-- Goal Area (Top/Left for Landscape) -->
                            <div class="absolute top-0 left-1/2 w-32 h-16 border-b-2 border-x-2 border-white/60 transform -translate-x-1/2 rounded-b-lg md:top-1/2 md:left-0 md:w-16 md:h-32 md:border-b-0 md:border-r-2 md:border-y-2 md:rounded-b-none md:rounded-r-lg md:-translate-y-1/2 md:translate-x-0"></div>
                            
                            <!-- Goal Area (Bottom/Right for Landscape) -->
                            <div class="absolute bottom-0 left-1/2 w-32 h-16 border-t-2 border-x-2 border-white/60 transform -translate-x-1/2 rounded-t-lg md:bottom-auto md:top-1/2 md:right-0 md:w-16 md:h-32 md:border-t-0 md:border-l-2 md:border-y-2 md:rounded-t-none md:rounded-l-lg md:-translate-y-1/2"></div>

                            <!-- LOGIC PEMAIN -->
                            @php
                                // Mengambil 1 pemain untuk setiap posisi sebagai contoh Starting 5
                                $gk = $team->players->where('position', 'GK')->first();
                                $anchor = $team->players->where('position', 'Anchor')->first();
                                $flanks = $team->players->where('position', 'Flank')->take(2); // Ambil max 2 flank
                                $pivot = $team->players->where('position', 'Pivot')->first();
                            @endphp

                            <!-- 1. KIPER (GK) - Bawah Tengah -->
                            <div class="absolute bottom-[5%] left-1/2 transform -translate-x-1/2 flex flex-col items-center z-10 md:left-[5%] md:top-1/2 md:translate-y-1/2 md:translate-x-0">
                                @include('teams.partials.player-marker', ['player' => $gk, 'role' => 'GK', 'color' => 'bg-yellow-400'])
                            </div>

                            <!-- 2. ANCHOR - Sedikit di depan Kiper -->
                            <div class="absolute bottom-[25%] left-1/2 transform -translate-x-1/2 flex flex-col items-center z-10 md:left-[25%] md:top-1/2 md:translate-y-1/2">
                                @include('teams.partials.player-marker', ['player' => $anchor, 'role' => 'ANC', 'color' => 'bg-blue-500'])
                            </div>

                            <!-- 3. FLANK KIRI -->
                            <div class="absolute top-[45%] left-[15%] flex flex-col items-center z-10 md:top-[15%] md:left-[50%] md:-translate-x-1/2">
                                @include('teams.partials.player-marker', ['player' => $flanks->first(), 'role' => 'FL', 'color' => 'bg-blue-500'])
                            </div>

                            <!-- 4. FLANK KANAN -->
                            <div class="absolute top-[45%] right-[15%] flex flex-col items-center z-10 md:bottom-[15%] md:top-auto md:left-[50%] md:-translate-x-1/2">
                                @include('teams.partials.player-marker', ['player' => $flanks->skip(1)->first(), 'role' => 'FR', 'color' => 'bg-blue-500'])
                            </div>

                            <!-- 5. PIVOT - Paling Depan -->
                            <div class="absolute top-[15%] left-1/2 transform -translate-x-1/2 flex flex-col items-center z-10 md:right-[15%] md:left-auto md:top-1/2 md:translate-y-1/2">
                                @include('teams.partials.player-marker', ['player' => $pivot, 'role' => 'PVT', 'color' => 'bg-red-500'])
                            </div>

                        </div>
                        
                        <div class="mt-4 text-xs text-gray-400 text-center">
                            *Visualisasi otomatis mengambil pemain pertama dari setiap posisi yang tersedia.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>