<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Match;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index()
    {
        $totalGoals = Match::where('is_played', true)->sum('home_score') +
                      Match::where('is_played', true)->sum('away_score');

        $totalMatches = Match::where('is_played', true)->count();

        // Mock data for cards (you can expand this with actual card tracking)
        $totalYellowCards = 124; // This would come from a cards table in real implementation
        $totalRedCards = 8; // This would come from a cards table in real implementation

        // Top scorers (mock data - you'd need a players table for real implementation)
        $topScorers = [
            (object)['id' => 1, 'name' => 'Kylian Mbappé', 'team_name' => 'France', 'goals' => 7],
            (object)['id' => 2, 'name' => 'Lionel Messi', 'team_name' => 'Argentina', 'goals' => 6],
            (object)['id' => 3, 'name' => 'Julian Alvarez', 'team_name' => 'Argentina', 'goals' => 4],
            (object)['id' => 4, 'name' => 'Olivier Giroud', 'team_name' => 'France', 'goals' => 4],
            (object)['id' => 5, 'name' => 'Richarlison', 'team_name' => 'Brazil', 'goals' => 3],
        ];

        $teamStats = Team::orderBy('points', 'desc')
            ->orderBy('goals_for', 'desc')
            ->get();

        return response()->json([
            'total_goals' => $totalGoals,
            'total_matches' => $totalMatches,
            'total_yellow_cards' => $totalYellowCards,
            'total_red_cards' => $totalRedCards,
            'top_scorers' => $topScorers,
            'team_stats' => $teamStats,
        ]);
    }

    public function groups()
    {
        $groups = [];
        $teams = Team::orderBy('group_name')->orderBy('points', 'desc')->get();

        foreach ($teams as $team) {
            if ($team->group_name) {
                if (!isset($groups[$team->group_name])) {
                    $groups[$team->group_name] = [
                        'name' => $team->group_name,
                        'teams' => []
                    ];
                }
                $groups[$team->group_name]['teams'][] = $team;
            }
        }

        ksort($groups);
        return response()->json(array_values($groups));
    }
}
