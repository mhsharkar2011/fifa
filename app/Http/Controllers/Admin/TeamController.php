<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TeamController extends Controller
{
    /**
     * Display a listing of teams.
     */
    public function index()
    {
        try {
            $teams = Team::orderBy('group_name')->orderBy('name')->get();
            return response()->json($teams);
        } catch (\Exception $e) {
            Log::error('Error fetching teams: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch teams'], 500);
        }
    }

    /**
     * Store a newly created team.
     */
    public function store(Request $request)
    {
        try {
            Log::info('Store team request:', $request->all());

            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'country_code' => 'required|string|size:3',
                'flag_emoji' => 'required|string',
                'group_name' => 'nullable|string|size:1',
                'fifa_ranking' => 'nullable|string',
            ]);

            $team = Team::create($validated);

            Log::info('Team created:', $team->toArray());

            return response()->json([
                'success' => true,
                'message' => 'Team created successfully',
                'data' => $team
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating team: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create team: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified team.
     */
    public function update(Request $request, Team $team)
    {
        try {
            Log::info('Update team request:', ['id' => $team->id, 'data' => $request->all()]);

            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'country_code' => 'required|string|size:3',
                'flag_emoji' => 'required|string',
                'group_name' => 'nullable|string|size:1',
                'fifa_ranking' => 'nullable|string',
                'points' => 'nullable|integer',
                'played' => 'nullable|integer',
                'won' => 'nullable|integer',
                'drawn' => 'nullable|integer',
                'lost' => 'nullable|integer',
                'goals_for' => 'nullable|integer',
                'goals_against' => 'nullable|integer',
            ]);

            $team->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Team updated successfully',
                'data' => $team
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating team: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update team: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified team.
     */
    public function destroy(Team $team)
    {
        try {
            $team->delete();
            return response()->json([
                'success' => true,
                'message' => 'Team deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting team: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete team'
            ], 500);
        }
    }
}
