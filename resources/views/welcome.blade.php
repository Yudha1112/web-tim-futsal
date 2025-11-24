<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liga Futsal Indonesia - Official Portal</title>
    
    <!-- Fonts: Oswald (Sporty) & Inter (Clean) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Oswald:wght@400;500;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Oswald', sans-serif; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* Animations */
        .animate-pulse-slow { animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        .glass-effect {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .live-blink {
            animation: blinker 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes blinker {
            50% { opacity: 0; }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 antialiased selection:bg-blue-500 selection:text-white">

    <!-- 1. NAVBAR (Floating Glass) -->
    <nav class="fixed w-full z-50 transition-all duration-300" id="navbar">
        <div class="glass-effect">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <!-- Logo -->
                    <a href="/" class="flex items-center gap-3 group">
                        <div class="relative">
                            <div class="absolute inset-0 bg-blue-500 blur rounded-full opacity-50 group-hover:opacity-100 transition"></div>
                            <div class="relative w-10 h-10 bg-slate-900 border border-slate-700 rounded-xl flex items-center justify-center text-white font-heading font-bold text-xl">
                                L
                            </div>
                        </div>
                        <div class="leading-none">
                            <span class="block text-xl font-heading font-bold text-white tracking-tighter">LIGA<span class="text-blue-500">FUTSAL</span></span>
                            <span class="block text-[10px] font-bold text-slate-400 tracking-widest uppercase">Indonesia</span>
                        </div>
                    </a>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                        <a href="#matches" class="hover:text-white hover:scale-105 transition">Pertandingan</a>
                        <a href="#standings" class="hover:text-white hover:scale-105 transition">Klasemen</a>
                        <a href="#news" class="hover:text-white hover:scale-105 transition">Berita</a>
                        <a href="#" class="hover:text-white hover:scale-105 transition">Statistik</a>
                    </div>

                    <!-- Auth Buttons -->
                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-500 px-5 py-2.5 rounded-full transition shadow-lg shadow-blue-900/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white transition">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-sm font-bold text-slate-900 bg-white hover:bg-slate-200 px-5 py-2.5 rounded-full transition">
                                        Daftar Tim
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION (Immersive) -->
    <div class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        <!-- Background Video/Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1518605348435-2c99010197bb?q=80&w=2069&auto=format&fit=crop" class="w-full h-full object-cover opacity-30 scale-105 animate-pulse-slow">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/60 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content -->
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-blue-500/30 bg-blue-500/10 text-blue-400 text-xs font-bold uppercase tracking-wider backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                    Official Season 2025
                </div>
                
                <h1 class="text-5xl md:text-7xl font-heading font-bold text-white leading-tight">
                    RAIH KEJAYAAN <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">DI LAPANGAN.</span>
                </h1>
                
                <p class="text-lg text-slate-400 max-w-lg leading-relaxed">
                    Platform manajemen kompetisi futsal modern. Pantau jadwal, hasil real-time, dan statistik pemain bintang masa depan.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#matches" class="px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition shadow-lg shadow-blue-900/30 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Cek Jadwal
                    </a>
                    <a href="#standings" class="px-8 py-4 border border-slate-700 bg-slate-900/50 hover:bg-slate-800 text-white font-bold rounded-xl transition flex items-center gap-2 backdrop-blur-sm">
                        Lihat Klasemen
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="flex items-center gap-8 pt-4 border-t border-white/10">
                    <div>
                        <p class="text-3xl font-heading font-bold text-white">{{ $totalTeams }}</p>
                        <p class="text-xs text-slate-500 uppercase tracking-widest">Klub</p>
                    </div>
                    <div class="w-px h-8 bg-white/10"></div>
                    <div>
                        <p class="text-3xl font-heading font-bold text-white">{{ $totalPlayers }}</p>
                        <p class="text-xs text-slate-500 uppercase tracking-widest">Atlet</p>
                    </div>
                    <div class="w-px h-8 bg-white/10"></div>
                    <div>
                        <p class="text-3xl font-heading font-bold text-white">12</p>
                        <p class="text-xs text-slate-500 uppercase tracking-widest">Kota</p>
                    </div>
                </div>
            </div>

            <!-- Right Content: Featured Match Card -->
            <div class="hidden lg:block relative">
                <!-- Glow Effect -->
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-600 rounded-2xl blur opacity-30"></div>
                
                <div class="relative bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-2xl">
                    <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-800">
                        <span class="text-xs font-bold text-blue-400 uppercase tracking-wider">Pertandingan Selanjutnya</span>
                        <span class="text-xs font-bold text-slate-500">Big Match</span>
                    </div>

                    @if($upcomingGames->count() > 0)
                        @php $nextGame = $upcomingGames->first(); @endphp
                        <div class="flex justify-between items-center">
                            <!-- Home -->
                            <div class="text-center w-1/3">
                                @if($nextGame->homeTeam->logo)
                                    <img src="{{ asset('storage/' . $nextGame->homeTeam->logo) }}" class="w-20 h-20 rounded-full object-cover mx-auto mb-3 border-2 border-slate-700 shadow-lg">
                                @else
                                    <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center text-slate-500 font-bold text-2xl border-2 border-slate-700 mx-auto mb-3">
                                        {{ substr($nextGame->homeTeam->name, 0, 1) }}
                                    </div>
                                @endif
                                <h3 class="font-heading font-bold text-white text-lg leading-tight truncate">{{ $nextGame->homeTeam->name }}</h3>
                            </div>

                            <!-- VS -->
                            <div class="text-center w-1/3">
                                <div class="text-3xl font-heading font-bold text-slate-600 mb-1">VS</div>
                                <div class="text-sm font-bold text-white bg-slate-800 py-1 px-3 rounded-full inline-block border border-slate-700">
                                    {{ $nextGame->match_date->format('H:i') }} WIB
                                </div>
                                <p class="text-xs text-slate-500 mt-2">{{ $nextGame->match_date->format('d M Y') }}</p>
                                <p class="text-xs text-blue-500 mt-1 truncate">{{ $nextGame->location }}</p>
                            </div>

                            <!-- Away -->
                            <div class="text-center w-1/3">
                                @if($nextGame->awayTeam->logo)
                                    <img src="{{ asset('storage/' . $nextGame->awayTeam->logo) }}" class="w-20 h-20 rounded-full object-cover mx-auto mb-3 border-2 border-slate-700 shadow-lg">
                                @else
                                    <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center text-slate-500 font-bold text-2xl border-2 border-slate-700 mx-auto mb-3">
                                        {{ substr($nextGame->awayTeam->name, 0, 1) }}
                                    </div>
                                @endif
                                <h3 class="font-heading font-bold text-white text-lg leading-tight truncate">{{ $nextGame->awayTeam->name }}</h3>
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            <a href="{{ route('public.match.show', $nextGame->id) }}" class="block w-full py-3 text-center text-sm font-bold text-slate-300 bg-slate-800 hover:bg-slate-700 rounded-xl transition">
                                LIHAT MATCH CENTRE
                            </a>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-slate-500">Belum ada jadwal pertandingan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- 3. LIVE TICKER (Running Text) -->
    <div class="bg-blue-600 text-white py-2 overflow-hidden relative z-20 shadow-lg border-t border-blue-500">
        <div class="whitespace-nowrap animate-[marquee_20s_linear_infinite] flex items-center gap-8 text-sm font-bold uppercase tracking-wide">
            <span>🔥 BREAKING: Pendaftaran Tim Musim 2025 Dibuka!</span>
            <span class="text-blue-300 mx-2">•</span>
            <span>🏆 Final Liga 2024: Garuda FC Juara Baru</span>
            <span class="text-blue-300 mx-2">•</span>
            <span>⚽ Top Scorer: Budi Santoso (15 Gol)</span>
            <span class="text-blue-300 mx-2">•</span>
            <span>📅 Jadwal Pekan Ini Telah Dirilis</span>
            <span class="text-blue-300 mx-2">•</span>
            <span>🔥 Siapkan Tim Terbaik Anda!</span>
        </div>
    </div>

    <!-- 4. MAIN CONTENT SECTION -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20" id="matches">
        
        <!-- Section Title -->
        <div class="flex items-end justify-between mb-10 border-b border-slate-800 pb-6">
            <div>
                <h2 class="text-4xl font-heading font-bold text-white">MATCH CENTRE</h2>
                <div class="h-1 w-20 bg-blue-600 mt-2 rounded-full"></div>
            </div>
            <!-- Filter Buttons (Visual Only) -->
            <div class="flex gap-2">
                <button class="px-4 py-2 bg-slate-800 text-white text-sm font-bold rounded-lg hover:bg-slate-700 transition">Semua</button>
                <button class="px-4 py-2 bg-transparent border border-slate-700 text-slate-400 text-sm font-bold rounded-lg hover:text-white transition">Live</button>
                <button class="px-4 py-2 bg-transparent border border-slate-700 text-slate-400 text-sm font-bold rounded-lg hover:text-white transition">Selesai</button>
            </div>
        </div>

        <!-- LIVE MATCHES GRID (Only show if active) -->
        @if($liveGames->count() > 0)
            <div class="mb-12">
                <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    SEDANG BERLANGSUNG
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($liveGames as $game)
                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 relative overflow-hidden group hover:border-slate-700 transition">
                            <div class="absolute top-0 left-0 w-1 h-full bg-red-500"></div>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-[10px] font-bold text-red-500 bg-red-500/10 px-2 py-1 rounded uppercase">Live • {{ $game->location }}</span>
                                <span class="text-xs font-bold text-slate-500">Babak 1</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <div class="font-heading font-bold text-white text-lg">{{ $game->homeTeam->name }}</div>
                                </div>
                                <div class="font-heading font-bold text-2xl text-white">{{ $game->score_home }}</div>
                            </div>
                            <div class="flex justify-between items-center mt-2">
                                <div class="flex items-center gap-3">
                                    <div class="font-heading font-bold text-white text-lg">{{ $game->awayTeam->name }}</div>
                                </div>
                                <div class="font-heading font-bold text-2xl text-white">{{ $game->score_away }}</div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-slate-800 text-center">
                                <a href="{{ route('public.match.show', $game->id) }}" class="text-xs font-bold text-slate-400 hover:text-white transition uppercase tracking-wide">Lihat Statistik &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- KIRI: JADWAL & HASIL (2/3) -->
            <div class="lg:col-span-2 space-y-12">
                
                <!-- Upcoming Matches -->
                <div>
                    <h3 class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-6 border-l-2 border-blue-600 pl-3">Jadwal Berikutnya</h3>
                    <div class="space-y-4">
                        @forelse($upcomingGames as $game)
                            <a href="{{ route('public.match.show', $game->id) }}" class="block bg-slate-900 border border-slate-800 rounded-xl p-4 hover:bg-slate-800/80 hover:border-blue-500/30 transition group">
                                <div class="flex items-center justify-between">
                                    <!-- Date Badge -->
                                    <div class="flex flex-col items-center justify-center w-16 h-16 bg-slate-950 rounded-lg border border-slate-700 group-hover:border-slate-600 transition">
                                        <span class="text-xs font-bold text-slate-400 uppercase">{{ $game->match_date->format('M') }}</span>
                                        <span class="text-xl font-heading font-bold text-white">{{ $game->match_date->format('d') }}</span>
                                    </div>

                                    <!-- Teams -->
                                    <div class="flex-1 px-4 md:px-8 grid grid-cols-3 items-center gap-2 md:gap-4">
                                        <div class="text-right">
                                            <span class="font-heading font-bold text-white text-base md:text-lg block truncate">{{ $game->homeTeam->name }}</span>
                                        </div>
                                        <div class="text-center">
                                            <span class="text-xs font-bold text-slate-400 bg-slate-800 px-3 py-1 rounded-full border border-slate-700">{{ $game->match_date->format('H:i') }}</span>
                                        </div>
                                        <div class="text-left">
                                            <span class="font-heading font-bold text-white text-base md:text-lg block truncate">{{ $game->awayTeam->name }}</span>
                                        </div>
                                    </div>

                                    <!-- Arrow Icon -->
                                    <div class="hidden sm:flex w-8 h-8 rounded-full border border-slate-700 items-center justify-center text-slate-500 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 bg-slate-900 rounded-xl border border-dashed border-slate-800 text-center text-slate-500">
                                Tidak ada jadwal pertandingan dalam waktu dekat.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Finished Matches -->
                <div>
                    <h3 class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-6 border-l-2 border-green-600 pl-3">Hasil Terakhir</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($finishedGames as $game)
                            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-slate-600 transition">
                                <div class="flex justify-between text-xs text-slate-500 mb-3">
                                    <span>{{ $game->match_date->format('d M Y') }}</span>
                                    <span class="text-green-500 font-bold bg-green-500/10 px-2 rounded">FULL TIME</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-3">
                                            @if($game->homeTeam->logo)
                                                <img src="{{ asset('storage/' . $game->homeTeam->logo) }}" class="w-6 h-6 rounded-full bg-white object-cover">
                                            @else
                                                <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-[10px] font-bold text-white">{{ substr($game->homeTeam->name, 0, 1) }}</div>
                                            @endif
                                            <span class="font-bold text-slate-200 {{ $game->score_home > $game->score_away ? 'text-white' : '' }}">{{ $game->homeTeam->name }}</span>
                                        </div>
                                        <span class="font-heading font-bold text-lg {{ $game->score_home > $game->score_away ? 'text-blue-400' : 'text-slate-400' }}">{{ $game->score_home }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-3">
                                            @if($game->awayTeam->logo)
                                                <img src="{{ asset('storage/' . $game->awayTeam->logo) }}" class="w-6 h-6 rounded-full bg-white object-cover">
                                            @else
                                                <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-[10px] font-bold text-white">{{ substr($game->awayTeam->name, 0, 1) }}</div>
                                            @endif
                                            <span class="font-bold text-slate-200 {{ $game->score_away > $game->score_home ? 'text-white' : '' }}">{{ $game->awayTeam->name }}</span>
                                        </div>
                                        <span class="font-heading font-bold text-lg {{ $game->score_away > $game->score_home ? 'text-blue-400' : 'text-slate-400' }}">{{ $game->score_away }}</span>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-800 text-center">
                                    <a href="{{ route('public.match.show', $game->id) }}" class="text-[10px] font-bold text-slate-500 hover:text-white transition uppercase">Statistik Pertandingan</a>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-2 p-6 text-center text-slate-500">Belum ada hasil pertandingan.</div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- KANAN: KLASEMEN & NEWS (1/3) -->
            <div class="space-y-12">
                
                <!-- KLASEMEN WIDGET -->
                <div id="standings" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl sticky top-24">
                    <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-800">
                        <h3 class="text-white font-heading font-bold text-lg">KLASEMEN</h3>
                        <span class="text-[10px] bg-blue-600 text-white px-2 py-1 rounded font-bold uppercase">Update</span>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-[10px] text-slate-500 uppercase">
                                <tr>
                                    <th class="py-2 font-bold w-6 text-center">#</th>
                                    <th class="py-2 font-bold">Klub</th>
                                    <th class="py-2 font-bold w-8 text-center">M</th>
                                    <th class="py-2 font-bold w-8 text-center">GD</th>
                                    <th class="py-2 font-bold w-8 text-right">Pts</th>
                                </tr>
                            </thead>
                            <tbody class="text-slate-300 divide-y divide-slate-800/50">
                                @forelse($standings->take(10) as $index => $row)
                                    <tr class="hover:bg-slate-800/50 transition">
                                        <td class="py-3 text-center font-bold {{ $index < 3 ? 'text-blue-400' : 'text-slate-600' }}">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="py-3 font-medium flex items-center gap-2">
                                            @if($row->logo)
                                                <img src="{{ asset('storage/' . $row->logo) }}" class="w-5 h-5 rounded-full bg-white object-cover">
                                            @else
                                                <div class="w-5 h-5 rounded-full bg-slate-700 flex items-center justify-center text-[8px] font-bold text-white">
                                                    {{ substr($row->name, 0, 1) }}
                                                </div>
                                            @endif
                                            <span class="truncate max-w-[100px]">{{ $row->name }}</span>
                                        </td>
                                        <td class="py-3 text-center text-slate-500">{{ $row->played }}</td>
                                        <td class="py-3 text-center text-slate-500 {{ $row->gd > 0 ? 'text-green-500' : ($row->gd < 0 ? 'text-red-500' : '') }}">
                                            {{ $row->gd > 0 ? '+' : '' }}{{ $row->gd }}
                                        </td>
                                        <td class="py-3 text-right font-heading font-bold text-white">
                                            {{ $row->points }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-slate-500 text-xs">Belum ada data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="#" class="text-xs font-bold text-blue-500 hover:text-blue-400 transition">Lihat Tabel Lengkap &rarr;</a>
                    </div>
                </div>

                <!-- BERITA WIDGET -->
                <div id="news">
                    <h3 class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-6 border-l-2 border-purple-600 pl-3">Berita Terbaru</h3>
                    <div class="space-y-6">
                        @forelse($latestNews ?? [] as $post)
                            <a href="{{ route('public.news.show', $post->slug) }}" class="group block">
                                <div class="relative h-40 rounded-xl overflow-hidden mb-3">
                                    @if($post->thumbnail)
                                        <img src="{{ asset('storage/' . $post->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                    @else
                                        <div class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-600">No Image</div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 to-transparent"></div>
                                    <span class="absolute bottom-3 left-3 text-[10px] font-bold bg-blue-600 text-white px-2 py-0.5 rounded uppercase">News</span>
                                </div>
                                <h4 class="font-bold text-white leading-snug group-hover:text-blue-400 transition mb-1">
                                    {{ $post->title }}
                                </h4>
                                <span class="text-xs text-slate-500">{{ $post->created_at->format('d M Y') }}</span>
                            </a>
                        @empty
                            <div class="text-slate-500 text-sm">Belum ada berita.</div>
                        @endforelse
                        
                        <a href="{{ route('public.news.index') }}" class="block w-full py-3 bg-slate-900 border border-slate-800 text-center text-sm font-bold text-slate-400 hover:bg-slate-800 hover:text-white rounded-xl transition">
                            Arsip Berita
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- 5. FOOTER -->
    <footer class="bg-slate-950 border-t border-slate-900 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <span class="text-2xl font-heading font-bold text-white">LIGA<span class="text-blue-500">FUTSAL</span></span>
                    <p class="mt-6 text-slate-400 text-sm leading-relaxed max-w-sm">
                        Portal resmi Liga Futsal Indonesia. Kami berdedikasi untuk memajukan olahraga futsal melalui teknologi, transparansi data, dan pengembangan talenta muda.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Navigasi</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-blue-400 transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Karir</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Ikuti Kami</h4>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-slate-900 rounded-full flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition">IG</a>
                        <a href="#" class="w-10 h-10 bg-slate-900 rounded-full flex items-center justify-center text-slate-400 hover:bg-blue-400 hover:text-white transition">TW</a>
                        <a href="#" class="w-10 h-10 bg-slate-900 rounded-full flex items-center justify-center text-slate-400 hover:bg-red-600 hover:text-white transition">YT</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-900 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs text-slate-500">&copy; 2025 Liga Futsal Indonesia. All rights reserved.</p>
                <div class="flex gap-6 text-xs text-slate-500">
                    <a href="#" class="hover:text-slate-300">Privacy Policy</a>
                    <a href="#" class="hover:text-slate-300">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Animation Config for Ticker -->
    <style>
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
    </style>

</body>
</html>