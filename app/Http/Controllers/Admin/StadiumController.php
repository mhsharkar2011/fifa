<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stadium;
use Illuminate\Http\Request;

class StadiumController extends Controller
{
    public function index()
    {
        return response()->json(Stadium::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'country_code' => 'required|string|size:3',
            'capacity' => 'required|string',
            'year_opened' => 'required|integer',
            'matches_count' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        $stadium = Stadium::create($validated);
        return response()->json($stadium, 201);
    }

    public function update(Request $request, Stadium $stadium)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'country_code' => 'required|string|size:3',
            'capacity' => 'required|string',
            'year_opened' => 'required|integer',
            'matches_count' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        $stadium->update($validated);
        return response()->json($stadium);
    }

    public function destroy(Stadium $stadium)
    {
        $stadium->delete();
        return response()->json(['message' => 'Stadium deleted']);
    }
}
