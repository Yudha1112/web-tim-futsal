<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function manager() {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function players() {
        return $this->hasMany(Player::class);
    }

    // --- TAMBAHAN RELASI KHUSUS KLASEMEN ---
    
    public function homeGames() {
        return $this->hasMany(Game::class, 'home_team_id');
    }

    public function awayGames() {
        return $this->hasMany(Game::class, 'away_team_id');
    }

    // Helper lama (opsional, tetap disimpan tidak apa-apa)
    public function games() {
        return Game::where('home_team_id', $this->id)
                    ->orWhere('away_team_id', $this->id);
    }
}