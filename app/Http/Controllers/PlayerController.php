<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    /**
     * Menampilkan daftar pemain.
     */
    public function index()
    {
        // Mulai query
        $query = Player::with('team');

        // Jika yang login adalah Manager, TAMPILKAN PEMAIN TIMNYA SAJA
        if (auth()->user()->role === 'manager' && auth()->user()->team) {
            $query->where('team_id', auth()->user()->team->id);
        }

        $players = $query->latest()->paginate(15);
        return view('players.index', compact('players'));
    }

    /**
     * Form tambah pemain.
     */
    public function create()
    {
        // Logika memilih Tim
        if (auth()->user()->role === 'manager') {
            $team = auth()->user()->team;
            // Jika manager belum punya tim, tendang ke halaman buat tim
            if (!$team) {
                return redirect()->route('teams.create')->with('error', 'Buat tim dulu sebelum menambah pemain!');
            }
            // Manager hanya punya 1 opsi tim (tim dia sendiri)
            $teams = collect([$team]); 
        } else {
            // Admin bebas pilih semua tim
            $teams = Team::all();
        }

        return view('players.create', compact('teams'));
    }

    /**
     * Simpan pemain baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|integer',
            'position' => 'required|string', // GK (Kiper), Anchor, Flank, Pivot
            'team_id' => 'required|exists:teams,id',
            'photo' => 'nullable|image|max:2048', // Max 2MB
            'height' => 'nullable|integer',
            'weight' => 'nullable|integer',
        ]);

        // 2. Validasi Keamanan: Manager gak boleh input ke tim orang lain
        if (auth()->user()->role === 'manager') {
            if ($request->team_id != auth()->user()->team->id) {
                abort(403, 'Anda tidak boleh menambah pemain ke tim orang lain.');
            }
        }

        // 3. Siapkan Data & Upload Foto
        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('players', 'public');
        }

        // 4. Simpan
        Player::create($data);

        return redirect()->route('players.index')->with('success', 'Pemain berhasil ditambahkan!');
    }

    /**
     * Lihat detail pemain.
     */
    public function show(Player $player)
    {
        return view('players.show', compact('player'));
    }

    /**
     * Form edit pemain.
     */
    public function edit(Player $player)
    {
        // Cek Hak Akses
        if (auth()->user()->role === 'manager' && auth()->user()->team->id !== $player->team_id) {
            abort(403, 'Bukan pemain tim Anda!');
        }

        // Siapkan list tim (sama seperti create)
        $teams = auth()->user()->role === 'admin' ? Team::all() : collect([auth()->user()->team]);
        
        return view('players.edit', compact('player', 'teams'));
    }

    /**
     * Update data pemain.
     */
    public function update(Request $request, Player $player)
    {
        // Cek Hak Akses
        if (auth()->user()->role === 'manager' && auth()->user()->team->id !== $player->team_id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|integer',
            'position' => 'required|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($player->photo) {
                Storage::disk('public')->delete($player->photo);
            }
            $data['photo'] = $request->file('photo')->store('players', 'public');
        }

        $player->update($data);

        return redirect()->route('players.index')->with('success', 'Data pemain diperbarui!');
    }

    /**
     * Hapus pemain.
     */
    public function destroy(Player $player)
    {
        // Cek Hak Akses
        if (auth()->user()->role === 'manager' && auth()->user()->team->id !== $player->team_id) {
            abort(403);
        }

        if ($player->photo) {
            Storage::disk('public')->delete($player->photo);
        }

        $player->delete();
        return redirect()->route('players.index')->with('success', 'Pemain dihapus.');
    }
}