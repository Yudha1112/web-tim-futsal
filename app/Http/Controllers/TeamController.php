<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    /**
     * Menampilkan daftar semua tim.
     */
    public function index()
    {
        // Ambil data tim, urutkan dari yang terbaru, paginasi 10 per halaman
        $teams = Team::latest()->paginate(10);
        return view('teams.index', compact('teams'));
    }

    /**
     * Menampilkan form untuk membuat tim baru.
     */
    public function create()
    {
        // Hanya satu tim per manager (opsional, bisa dihapus jika boleh banyak)
        if (auth()->user()->role === 'manager' && auth()->user()->team) {
            return redirect()->route('teams.index')->with('error', 'Anda sudah memiliki tim!');
        }

        return view('teams.create');
    }

    /**
     * Menyimpan tim baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255|unique:teams,name',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        // 2. Siapkan Data
        $data = $request->all();
        $data['slug'] = Str::slug($request->name); // Buat slug dari nama
        $data['manager_id'] = auth()->id(); // Otomatis set manager = user yang login

        // 3. Proses Upload Logo (Jika ada)
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // 4. Simpan ke Database
        Team::create($data);

        return redirect()->route('teams.index')->with('success', 'Tim berhasil dibuat!');
    }

    /**
     * Menampilkan detail satu tim.
     */
    public function show(Team $team)
    {
        // Muat juga data pemain agar bisa ditampilkan di detail tim
        $team->load('players'); 
        return view('teams.show', compact('team'));
    }

    /**
     * Menampilkan form edit tim.
     */
    public function edit(Team $team)
    {
        // Cek hak akses: Hanya Admin atau Manager Pemilik Tim yang boleh edit
        if (auth()->user()->role !== 'admin' && auth()->id() !== $team->manager_id) {
            abort(403, 'Anda tidak berhak mengedit tim ini.');
        }

        return view('teams.edit', compact('team'));
    }

    /**
     * Update data tim di database.
     */
    public function update(Request $request, Team $team)
    {
        // Cek hak akses lagi
        if (auth()->user()->role !== 'admin' && auth()->id() !== $team->manager_id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        // Cek jika ada upload logo baru
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($team->logo) {
                Storage::disk('public')->delete($team->logo);
            }
            // Simpan logo baru
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $team->update($data);

        return redirect()->route('teams.index')->with('success', 'Tim berhasil diperbarui!');
    }

    /**
     * Hapus tim dari database.
     */
    public function destroy(Team $team)
    {
        // Hanya Admin yang boleh menghapus
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang boleh menghapus tim.');
        }

        // Hapus file logo dari penyimpanan
        if ($team->logo) {
            Storage::disk('public')->delete($team->logo);
        }

        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Tim berhasil dihapus!');
    }
}