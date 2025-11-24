<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $casts = [
        'match_date' => 'datetime',
    ];
    protected $guarded = ['id'];

    public function homeTeam() {
        return $this->belongsTo(Team::class, 'home_team_id');
    }
    public function awayTeam() {
        return $this->belongsTo(Team::class, 'away_team_id');
    }
    public function events() {
        return $this->hasMany(GameEvent::class);
    }
}

