<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Stadium;
use App\Models\Play;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStats()
    {
        return response()->json([
            'teams' => Team::count(),
            'stadia' => Stadium::count(),
            'matches' => Play::count(),
            'completed_matches' => Play::where('is_played', true)->count(),
            'upcoming_matches' => Play::where('is_played', false)
                ->where('match_datetime', '>', now())
                ->count(),
            'recent_matches' => Play::with(['homeTeam', 'awayTeam', 'stadium'])
                ->orderBy('match_datetime', 'desc')
                ->limit(10)
                ->get()
        ]);
    }
}
