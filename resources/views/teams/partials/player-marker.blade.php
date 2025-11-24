@props(['player', 'role', 'color'])

@if($player)
    <!-- Pion Pemain -->
    <div class="relative group cursor-pointer">
        <!-- Jersey Circle -->
        <div class="w-10 h-10 {{ $color }} rounded-full border-2 border-white shadow-lg flex items-center justify-center text-white font-bold text-sm transform transition group-hover:scale-110">
            {{ $player->number }}
        </div>
        <!-- Tooltip Nama -->
        <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 bg-black/80 text-white text-[10px] px-2 py-1 rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition z-20">
            {{ $player->name }}
        </div>
        <!-- Posisi Label -->
        <span class="absolute -top-4 left-1/2 transform -translate-x-1/2 text-[10px] font-bold text-white/80 drop-shadow-md">
            {{ $role }}
        </span>
    </div>
@else
    <!-- Slot Kosong -->
    <div class="w-10 h-10 bg-gray-400/50 rounded-full border-2 border-dashed border-white/50 flex items-center justify-center text-white/50 text-xs">
        ?
    </div>
@endif