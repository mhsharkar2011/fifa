<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        return response()->json(Team::orderBy('group_name')->orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'country_code' => 'required|string|size:3',
            'flag_emoji' => 'required|string',
            'group_name' => 'nullable|string|size:1',
            'fifa_ranking' => 'nullable|string',
        ]);

        $team = Team::create($validated);
        return response()->json($team, 201);
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'country_code' => 'required|string|size:3',
            'flag_emoji' => 'required|string',
            'group_name' => 'nullable|string|size:1',
            'points' => 'integer',
            'played' => 'integer',
            'won' => 'integer',
            'drawn' => 'integer',
            'lost' => 'integer',
            'goals_for' => 'integer',
            'goals_against' => 'integer',
            'fifa_ranking' => 'nullable|string',
        ]);

        $team->update($validated);
        return response()->json($team);
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return response()->json(['message' => 'Team deleted']);
    }
}
