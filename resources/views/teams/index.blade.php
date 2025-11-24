<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Tim Futsal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Tombol Tambah (Hanya untuk Manager yang belum punya tim atau Admin) -->
            @if(auth()->user()->role === 'admin' || (auth()->user()->role === 'manager' && !auth()->user()->team))
                <div class="mb-6 flex justify-end">
                    <a href="{{ route('teams.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 shadow-sm flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Buat Tim Baru
                    </a>
                </div>
            @endif

            <!-- Flash Message Success -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($teams as $team)
                            <div class="border border-gray-200 rounded-xl p-5 hover:shadow-lg transition bg-white flex flex-col h-full relative group">
                                
                                <div class="flex items-center space-x-4 mb-4">
                                    <!-- Logo Tim -->
                                    <a href="{{ route('teams.show', $team->id) }}" class="flex-shrink-0">
                                        @if($team->logo)
                                            <img src="{{ asset('storage/' . $team->logo) }}" class="w-16 h-16 rounded-full object-cover border-2 border-gray-100 group-hover:border-blue-200 transition">
                                        @else
                                            <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 font-bold text-xl border-2 border-blue-100">
                                                {{ substr($team->name, 0, 2) }}
                                            </div>
                                        @endif
                                    </a>
                                    
                                    <div class="overflow-hidden">
                                        <h3 class="text-lg font-bold text-gray-900 truncate">
                                            <a href="{{ route('teams.show', $team->id) }}" class="hover:text-blue-600 transition">
                                                {{ $team->name }}
                                            </a>
                                        </h3>
                                        <p class="text-sm text-gray-500 truncate">Mgr: {{ $team->manager->name }}</p>
                                    </div>
                                </div>

                                <!-- Bagian Bawah: Tombol Detail & Aksi -->
                                <div class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center">
                                    
                                    <!-- Link ke Halaman Formasi -->
                                    <a href="{{ route('teams.show', $team->id) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                        Lihat Formasi <span class="text-lg">&rarr;</span>
                                    </a>

                                    <div class="flex items-center gap-3">
                                        <!-- Badge Jumlah Pemain -->
                                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full font-medium">
                                            {{ $team->players->count() }} Pemain
                                        </span>

                                        <!-- Tombol Aksi (Edit/Hapus) -->
                                        @if(auth()->user()->role === 'admin' || auth()->id() === $team->manager_id)
                                            <div class="flex items-center gap-2 border-l border-gray-200 pl-3 ml-1">
                                                <a href="{{ route('teams.edit', $team->id) }}" class="text-gray-400 hover:text-blue-600 transition" title="Edit Tim">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </a>
                                                
                                                <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus tim ini? Semua data pemain juga akan terhapus.')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus Tim">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $teams->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>