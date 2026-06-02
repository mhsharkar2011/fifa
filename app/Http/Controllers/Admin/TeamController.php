<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TeamController extends Controller
{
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

    public function store(Request $request)
    {
        try {
            Log::info('Store team request:', $request->all());

            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'country_code' => 'required|string|size:3',
                'flag_emoji' => 'required|string|max:10',
                'group_name' => 'nullable|string|max:1',
                'fifa_ranking' => 'nullable|string|max:10',
            ]);

            $team = Team::create($validated);

            Log::info('Team created successfully:', ['id' => $team->id]);

            return response()->json([
                'success' => true,
                'message' => 'Team created successfully',
                'data' => $team
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creating team: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create team: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, int $id)
    {
        try {
            Log::info('Update team request:', ['id' => $id, 'data' => $request->all()]);

            $team = Team::find($id);

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'Team not found'
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'country_code' => 'required|string|size:3',
                'flag_emoji' => 'required|string|max:10',
                'group_name' => 'nullable|string|max:1',
                'fifa_ranking' => 'nullable|string|max:10',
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

    public function destroy(int $id)
    {
        try {
            $team = Team::find($id);

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'Team not found'
                ], 404);
            }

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
