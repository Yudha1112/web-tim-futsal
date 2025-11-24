<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use App\Models\Player;
use App\Models\Post;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        // 1. Data Pertandingan (Live, Upcoming, Finished)
        $liveGames = Game::with(['homeTeam', 'awayTeam'])->where('status', 'ongoing')->get();
        $upcomingGames = Game::with(['homeTeam', 'awayTeam'])->where('status', 'scheduled')->orderBy('match_date', 'asc')->take(4)->get();
        $finishedGames = Game::with(['homeTeam', 'awayTeam'])->where('status', 'finished')->orderBy('match_date', 'desc')->take(4)->get();
        
        // 2. Statistik Umum
        $totalTeams = Team::count();
        $totalPlayers = Player::count();
        
        // 3. Berita
        $latestNews = Post::where('status', 'published')->latest()->take(3)->get();

        // 4. LOGIKA HITUNG KLASEMEN
        $teams = Team::with(['homeGames' => function($q) {
            $q->where('status', 'finished');
        }, 'awayGames' => function($q) {
            $q->where('status', 'finished');
        }])->get();

        $standings = $teams->map(function($team) {
            $played = 0;
            $won = 0;
            $drawn = 0;
            $lost = 0;
            $gf = 0; // Goals For (Cetak Gol)
            $ga = 0; // Goals Against (Kebobolan)

            // Hitung dari laga Home
            foreach ($team->homeGames as $game) {
                $played++;
                $gf += $game->score_home;
                $ga += $game->score_away;
                if ($game->score_home > $game->score_away) $won++;
                elseif ($game->score_home == $game->score_away) $drawn++;
                else $lost++;
            }

            // Hitung dari laga Away
            foreach ($team->awayGames as $game) {
                $played++;
                $gf += $game->score_away;
                $ga += $game->score_home;
                if ($game->score_away > $game->score_home) $won++;
                elseif ($game->score_away == $game->score_home) $drawn++;
                else $lost++;
            }

            $points = ($won * 3) + ($drawn * 1);
            $gd = $gf - $ga; // Selisih Gol

            return (object) [
                'id' => $team->id,
                'name' => $team->name,
                'logo' => $team->logo,
                'played' => $played,
                'won' => $won,
                'drawn' => $drawn,
                'lost' => $lost,
                'gf' => $gf,
                'ga' => $ga,
                'gd' => $gd,
                'points' => $points,
            ];
        });

        // Urutkan: Poin Tertinggi > Selisih Gol (GD) > Produktivitas Gol (GF)
        $standings = $standings->sort(function ($a, $b) {
            if ($a->points === $b->points) {
                if ($a->gd === $b->gd) {
                    return $b->gf <=> $a->gf;
                }
                return $b->gd <=> $a->gd;
            }
            return $b->points <=> $a->points;
        })->values();

        return view('welcome', compact('liveGames', 'upcomingGames', 'finishedGames', 'totalTeams', 'totalPlayers', 'latestNews', 'standings'));
    }

    // ... (Method matchDetail, newsIndex, newsShow biarkan tetap sama) ...
    public function matchDetail(Game $game)
    {
        $game->load(['homeTeam.players', 'awayTeam.players', 'events.player']);
        $events = $game->events->sortBy('minute');
        return view('public.match-show', compact('game', 'events'));
    }

    public function newsIndex()
    {
        $posts = Post::where('status', 'published')->latest()->paginate(9);
        return view('public.news-index', compact('posts'));
    }

    public function newsShow(Post $post)
    {
        return view('public.news-show', compact('post'));
    }
}