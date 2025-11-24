<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Menampilkan daftar pertandingan.
     */
    public function index()
    {
        // Urutkan pertandingan dari tanggal yang paling dekat
        $games = Game::with(['homeTeam', 'awayTeam'])
            ->orderBy('match_date', 'asc')
            ->paginate(10);
            
        return view('games.index', compact('games'));
    }

    /**
     * Form buat jadwal baru (Hanya Admin).
     */
    public function create()
    {
        // Cek Hak Akses
        if (auth()->user()->role !== 'admin') {
             abort(403, 'Hanya Admin yang boleh membuat jadwal.');
        }

        $teams = Team::all();
        return view('games.create', compact('teams'));
    }

    /**
     * Simpan jadwal baru.
     */
    public function store(Request $request)
    {
        // Cek Hak Akses
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'home_team_id' => 'required|exists:teams,id',
            // Rule 'different' memastikan tim home & away tidak boleh sama
            'away_team_id' => 'required|exists:teams,id|different:home_team_id', 
            'match_date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        Game::create($request->all());

        return redirect()->route('games.index')->with('success', 'Jadwal pertandingan berhasil dibuat!');
    }

    /**
     * Detail pertandingan (Skor & Event).
     */
    public function show(Game $game)
    {
        return view('games.show', compact('game'));
    }

    /**
     * Form edit skor / jadwal.
     */
    public function edit(Game $game)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang boleh mengedit pertandingan.');
        }
        
        $teams = Team::all();
        return view('games.edit', compact('game', 'teams'));
    }

    /**
     * Update skor/status.
     */
    public function update(Request $request, Game $game)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'match_date' => 'required|date',
            'location' => 'required|string',
            'score_home' => 'nullable|integer',
            'score_away' => 'nullable|integer',
            'status' => 'required|in:scheduled,ongoing,finished',
        ]);

        $game->update($request->all());

        return redirect()->route('games.index')->with('success', 'Data pertandingan diperbarui!');
    }

    /**
     * Hapus jadwal.
     */
    public function destroy(Game $game)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $game->delete();
        return redirect()->route('games.index')->with('success', 'Pertandingan dihapus.');
    }
    
    /**
     * Fitur Export CSV (Download Jadwal).
     */
    public function exportCsv()
    {
        $games = Game::with(['homeTeam', 'awayTeam'])->get();
        $filename = "jadwal-futsal-" . date('Y-m-d') . ".csv";
        
        // Header agar browser mengenali ini sebagai file download
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($games) {
            $file = fopen('php://output', 'w');
            // Tulis baris Judul Kolom
            fputcsv($file, ['Tanggal', 'Jam', 'Home Team', 'Away Team', 'Lokasi', 'Status']);

            // Tulis Data
            foreach ($games as $game) {
                fputcsv($file, [
                    $game->match_date->format('Y-m-d'),
                    $game->match_date->format('H:i'),
                    $game->homeTeam->name,
                    $game->awayTeam->name,
                    $game->location,
                    $game->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}