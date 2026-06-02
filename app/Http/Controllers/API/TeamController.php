<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TeamController extends Controller
{
    /**
     * Display a listing of teams.
     * GET /api/v1/teams
     */
    public function index(Request $request)
    {
        try {
            $query = Team::query();

            // Filter by group
            if ($request->has('group')) {
                $query->where('group_name', $request->group);
            }

            // Filter by search
            if ($request->has('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            // Sort
            $sortField = $request->get('sort', 'points');
            $sortOrder = $request->get('order', 'desc');
            $query->orderBy($sortField, $sortOrder);

            // Pagination
            $perPage = $request->get('per_page', 20);
            $teams = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $teams->items(),
                'meta' => [
                    'current_page' => $teams->currentPage(),
                    'last_page' => $teams->lastPage(),
                    'per_page' => $teams->perPage(),
                    'total' => $teams->total()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch teams',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created team.
     * POST /api/v1/teams
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100|unique:teams,name',
                'country_code' => 'required|string|size:3|unique:teams,country_code',
                'flag_emoji' => 'required|string|max:10',
                'group_name' => 'nullable|string|size:1|in:A,B,C,D,E,F,G,H',
                'fifa_ranking' => 'nullable|integer|min:1|max:250',
                'points' => 'nullable|integer|min:0',
                'played' => 'nullable|integer|min:0',
                'won' => 'nullable|integer|min:0',
                'drawn' => 'nullable|integer|min:0',
                'lost' => 'nullable|integer|min:0',
                'goals_for' => 'nullable|integer|min:0',
                'goals_against' => 'nullable|integer|min:0',
            ]);

            $team = Team::create($validated);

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
            Log::error('Team creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create team',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified team.
     * GET /api/v1/teams/{id}
     */
    public function show($id)
    {
        try {
            $team = Team::with(['homeMatches', 'awayMatches'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $team
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }
    }

    /**
     * Update the specified team.
     * PUT/PATCH /api/v1/teams/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|string|max:100|unique:teams,name,' . $id,
                'country_code' => 'sometimes|string|size:3|unique:teams,country_code,' . $id,
                'flag_emoji' => 'sometimes|string|max:10',
                'group_name' => 'nullable|string|size:1|in:A,B,C,D,E,F,G,H',
                'fifa_ranking' => 'nullable|integer|min:1|max:250',
                'points' => 'nullable|integer|min:0',
                'played' => 'nullable|integer|min:0',
                'won' => 'nullable|integer|min:0',
                'drawn' => 'nullable|integer|min:0',
                'lost' => 'nullable|integer|min:0',
                'goals_for' => 'nullable|integer|min:0',
                'goals_against' => 'nullable|integer|min:0',
            ]);

            $team->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Team updated successfully',
                'data' => $team
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update team',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified team.
     * DELETE /api/v1/teams/{id}
     */
    public function destroy($id)
    {
        try {
            $team = Team::findOrFail($id);
            $team->delete();

            return response()->json([
                'success' => true,
                'message' => 'Team deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete team'
            ], 500);
        }
    }

    /**
     * Get teams by group.
     * GET /api/v1/teams/group/{group}
     */
    public function getByGroup($group)
    {
        try {
            $teams = Team::where('group_name', strtoupper($group))
                ->orderBy('points', 'desc')
                ->orderBy('goals_for', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $teams,
                'group' => $group
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch teams by group'
            ], 500);
        }
    }
}
