<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PostController;    // <--- Wajib ada
use App\Http\Controllers\PublicController;  // <--- Wajib ada
use Illuminate\Support\Facades\Route;

// --- 1. HALAMAN PUBLIK (Bisa diakses tanpa login) ---
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/match/{game}', [PublicController::class, 'matchDetail'])->name('public.match.show');
Route::get('/news', [PublicController::class, 'newsIndex'])->name('public.news.index');
Route::get('/news/{post:slug}', [PublicController::class, 'newsShow'])->name('public.news.show');


// --- 2. DASHBOARD (Wajib Login) ---
Route::get('/dashboard', function () {
    // Ambil data ringkasan untuk dashboard
    $totalTeams = \App\Models\Team::count();
    $totalPlayers = \App\Models\Player::count();
    $upcomingGames = \App\Models\Game::where('status', 'scheduled')->count();
    
    // Cek Tim Saya (Khusus Manager)
    $myTeam = null;
    if(auth()->user()->role === 'manager') {
        $myTeam = auth()->user()->team;
    }

    return view('dashboard', compact('totalTeams', 'totalPlayers', 'upcomingGames', 'myTeam'));
})->middleware(['auth', 'verified'])->name('dashboard');


// --- 3. FITUR MANAJEMEN (Wajib Login) ---
Route::middleware('auth')->group(function () {
    
    // Profile User (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Manajemen Tim
    Route::resource('teams', TeamController::class);

    // Manajemen Pemain
    Route::resource('players', PlayerController::class);

    // Manajemen Jadwal
    Route::get('games/export', [GameController::class, 'exportCsv'])->name('games.export');
    Route::resource('games', GameController::class);

    // Manajemen Berita (Admin Only) -> INI YANG TADI HILANG
    Route::resource('posts', PostController::class);

});

require __DIR__.'/auth.php';