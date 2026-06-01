<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paly;
use App\Models\Team;
use App\Models\Stadium;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        $matches = Play::with(['homeTeam', 'awayTeam', 'stadium'])
            ->orderBy('match_datetime')
            ->paginate(20);
        return view('admin.matches.index', compact('matches'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();
        $stadia = Stadium::orderBy('name')->get();
        return view('admin.matches.create', compact('teams', 'stadia'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'home_team_id' => 'required|exists:teams,id',
            'away_team_id' => 'required|exists:teams,id|different:home_team_id',
            'stadium_id' => 'required|exists:stadia,id',
            'match_datetime' => 'required|date',
            'stage' => 'required|string',
            'group_name' => 'nullable|string|size:1',
        ]);

        Play::create($validated);
        return redirect()->route('admin.matches.index')->with('success', 'Match created successfully');
    }

    public function edit(Play $match)
    {
        $teams = Team::orderBy('name')->get();
        $stadia = Stadium::orderBy('name')->get();
        return view('admin.matches.edit', compact('match', 'teams', 'stadia'));
    }

    public function update(Request $request, Play $match)
    {
        $validated = $request->validate([
            'home_team_id' => 'required|exists:teams,id',
            'away_team_id' => 'required|exists:teams,id|different:home_team_id',
            'stadium_id' => 'required|exists:stadia,id',
            'match_datetime' => 'required|date',
            'stage' => 'required|string',
            'group_name' => 'nullable|string|size:1',
            'home_score' => 'nullable|integer|min:0',
            'away_score' => 'nullable|integer|min:0',
            'is_played' => 'boolean',
            'status' => 'string',
        ]);

        $match->update($validated);

        // Update team statistics if match is completed
        if ($validated['is_played'] && isset($validated['home_score']) && isset($validated['away_score'])) {
            $this->updateTeamStats($match);
        }

        return redirect()->route('admin.matches.index')->with('success', 'Match updated successfully');
    }

    public function destroy(Play $match)
    {
        $match->delete();
        return redirect()->route('admin.matches.index')->with('success', 'Match deleted successfully');
    }

    private function updateTeamStats($match)
    {
        $homeTeam = $match->homeTeam;
        $awayTeam = $match->awayTeam;

        $homeTeam->played++;
        $awayTeam->played++;

        $homeTeam->goals_for += $match->home_score;
        $homeTeam->goals_against += $match->away_score;
        $awayTeam->goals_for += $match->away_score;
        $awayTeam->goals_against += $match->home_score;

        if ($match->home_score > $match->away_score) {
            $homeTeam->won++;
            $homeTeam->points += 3;
            $awayTeam->lost++;
        } elseif ($match->home_score < $match->away_score) {
            $awayTeam->won++;
            $awayTeam->points += 3;
            $homeTeam->lost++;
        } else {
            $homeTeam->drawn++;
            $homeTeam->points += 1;
            $awayTeam->drawn++;
            $awayTeam->points += 1;
        }

        $homeTeam->save();
        $awayTeam->save();
    }
}
