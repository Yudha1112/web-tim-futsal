<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }} - Match Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Oswald', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- NAVBAR SIMPLE -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-slate-900 font-bold font-heading text-xl">
                &larr; LIGA<span class="text-blue-600">FUTSAL</span>
            </a>
            <span class="text-xs font-bold bg-slate-100 text-slate-500 px-2 py-1 rounded">MATCH CENTER</span>
        </div>
    </nav>

    <!-- SCOREBOARD HEADER -->
    <div class="bg-slate-900 text-white py-12 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        <div class="max-w-4xl mx-auto px-4 relative z-10">
            <div class="text-center text-slate-400 text-sm font-bold uppercase tracking-widest mb-6">
                {{ $game->match_date->format('d F Y • H:i') }} WIB | {{ $game->location }}
            </div>
            
            <div class="flex justify-between items-center">
                <!-- HOME -->
                <div class="flex-1 text-center">
                    @if($game->homeTeam->logo)
                        <img src="{{ asset('storage/' . $game->homeTeam->logo) }}" class="w-20 h-20 md:w-28 md:h-28 rounded-full object-cover mx-auto border-4 border-slate-700 shadow-xl">
                    @else
                        <div class="w-20 h-20 md:w-28 md:h-28 bg-slate-800 rounded-full flex items-center justify-center text-2xl font-bold border-4 border-slate-700 mx-auto">
                            {{ substr($game->homeTeam->name, 0, 1) }}
                        </div>
                    @endif
                    <h2 class="mt-4 text-lg md:text-2xl font-heading font-bold">{{ $game->homeTeam->name }}</h2>
                </div>

                <!-- SCORE -->
                <div class="px-4 md:px-12 text-center">
                    @if($game->status == 'scheduled')
                        <div class="text-4xl md:text-6xl font-heading font-bold text-slate-500">VS</div>
                    @else
                        <div class="flex items-center gap-4">
                            <span class="text-5xl md:text-7xl font-heading font-bold">{{ $game->score_home }}</span>
                            <span class="text-slate-600 text-4xl">-</span>
                            <span class="text-5xl md:text-7xl font-heading font-bold">{{ $game->score_away }}</span>
                        </div>
                        <div class="mt-2 inline-block px-3 py-1 rounded bg-{{ $game->status == 'ongoing' ? 'red' : 'green' }}-600 text-xs font-bold uppercase">
                            {{ $game->status == 'ongoing' ? 'LIVE • Babak 1' : 'Full Time' }}
                        </div>
                    @endif
                </div>

                <!-- AWAY -->
                <div class="flex-1 text-center">
                    @if($game->awayTeam->logo)
                        <img src="{{ asset('storage/' . $game->awayTeam->logo) }}" class="w-20 h-20 md:w-28 md:h-28 rounded-full object-cover mx-auto border-4 border-slate-700 shadow-xl">
                    @else
                        <div class="w-20 h-20 md:w-28 md:h-28 bg-slate-800 rounded-full flex items-center justify-center text-2xl font-bold border-4 border-slate-700 mx-auto">
                            {{ substr($game->awayTeam->name, 0, 1) }}
                        </div>
                    @endif
                    <h2 class="mt-4 text-lg md:text-2xl font-heading font-bold">{{ $game->awayTeam->name }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT GRID -->
    <div class="max-w-7xl mx-auto px-4 py-12" x-data="{ activeTab: 'timeline' }">
        
        <!-- Mobile Tabs -->
        <div class="flex md:hidden border-b border-slate-200 mb-6">
            <button @click="activeTab = 'timeline'" :class="activeTab === 'timeline' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500'" class="flex-1 py-3 font-bold text-sm border-b-2">Timeline</button>
            <button @click="activeTab = 'lineup'" :class="activeTab === 'lineup' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500'" class="flex-1 py-3 font-bold text-sm border-b-2">Formasi</button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- LEFT: TIMELINE & STATS (Shown on mobile if activeTab is timeline) -->
            <div class="lg:col-span-5" :class="{ 'hidden': activeTab !== 'timeline' && window.innerWidth < 1024, 'block': activeTab === 'timeline' || window.innerWidth >= 1024 }">
                <h3 class="font-heading font-bold text-xl text-slate-900 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Match Events
                </h3>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    @forelse($events as $event)
                        <div class="flex items-center mb-6 last:mb-0 relative">
                            <!-- Vertical Line -->
                            <div class="absolute left-1/2 -ml-px h-full w-0.5 bg-slate-100 -top-3 -z-10"></div>
                            
                            <!-- Home Event -->
                            <div class="flex-1 text-right pr-4">
                                @if($event->team_id == $game->home_team_id)
                                    <p class="font-bold text-slate-800 text-sm">{{ $event->player->name }}</p>
                                    <p class="text-xs text-slate-500 uppercase">{{ str_replace('_', ' ', $event->type) }}</p>
                                @endif
                            </div>

                            <!-- Minute Badge -->
                            <div class="w-10 h-10 rounded-full bg-slate-50 border-2 border-slate-200 flex items-center justify-center z-10 text-xs font-bold text-slate-600">
                                {{ $event->minute }}'
                            </div>

                            <!-- Away Event -->
                            <div class="flex-1 pl-4">
                                @if($event->team_id == $game->away_team_id)
                                    <p class="font-bold text-slate-800 text-sm">{{ $event->player->name }}</p>
                                    <p class="text-xs text-slate-500 uppercase">{{ str_replace('_', ' ', $event->type) }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-slate-400 text-sm py-4">Belum ada kejadian penting.</div>
                    @endforelse
                </div>

                <!-- Match Stats (Dummy for Demo) -->
                <div class="mt-8">
                    <h3 class="font-heading font-bold text-xl text-slate-900 mb-4">Statistik</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-xs font-bold text-slate-600 mb-1">
                                <span>{{ $game->score_home }}</span>
                                <span>GOALS</span>
                                <span>{{ $game->score_away }}</span>
                            </div>
                            <div class="flex h-2 rounded-full overflow-hidden bg-slate-100">
                                <div class="bg-blue-600" style="width: {{ ($game->score_home + $game->score_away) > 0 ? ($game->score_home / ($game->score_home + $game->score_away) * 100) : 50 }}%"></div>
                                <div class="bg-red-600 flex-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: LINEUPS & FORMATION (Shown on mobile if activeTab is lineup) -->
            <div class="lg:col-span-7" :class="{ 'hidden': activeTab !== 'lineup' && window.innerWidth < 1024, 'block': activeTab === 'lineup' || window.innerWidth >= 1024 }">
                
                <div class="flex justify-between items-center mb-6" x-data="{ team: 'home' }">
                    <h3 class="font-heading font-bold text-xl text-slate-900">Susunan Pemain</h3>
                    <div class="flex bg-white rounded-lg p-1 border border-slate-200 shadow-sm">
                        <button @click="team = 'home'" :class="team === 'home' ? 'bg-blue-50 text-blue-700' : 'text-slate-500'" class="px-4 py-1 text-xs font-bold rounded transition">Home</button>
                        <button @click="team = 'away'" :class="team === 'away' ? 'bg-red-50 text-red-700' : 'text-slate-500'" class="px-4 py-1 text-xs font-bold rounded transition">Away</button>
                    </div>
                </div>

                <!-- PITCH VISUALIZATION -->
                <div x-data="{ currentView: 'home' }" class="relative">
                    
                    <!-- HOME TEAM FORMATION -->
                    <div x-show="currentView === 'home'" class="transition-opacity duration-300">
                        @include('teams.partials.pitch-display', ['team' => $game->homeTeam, 'color' => 'bg-blue-600'])
                        <div class="mt-6 grid grid-cols-2 gap-4">
                            @foreach($game->homeTeam->players as $player)
                                <div class="flex items-center gap-3 p-2 rounded hover:bg-white hover:shadow-sm transition">
                                    <span class="w-6 text-center font-bold text-slate-400 text-sm">{{ $player->number }}</span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">{{ $player->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $player->position }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- AWAY TEAM FORMATION -->
                    <div x-show="currentView === 'away'" style="display: none;" class="transition-opacity duration-300">
                        @include('teams.partials.pitch-display', ['team' => $game->awayTeam, 'color' => 'bg-red-600'])
                        <div class="mt-6 grid grid-cols-2 gap-4">
                            @foreach($game->awayTeam->players as $player)
                                <div class="flex items-center gap-3 p-2 rounded hover:bg-white hover:shadow-sm transition">
                                    <span class="w-6 text-center font-bold text-slate-400 text-sm">{{ $player->number }}</span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">{{ $player->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $player->position }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Toggle Logic for Alpine above -->
                    <div class="hidden" 
                         x-effect="currentView = $parent.team">
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>