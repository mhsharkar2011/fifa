<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TeamController;
use App\Http\Controllers\API\StadiumController;
use App\Http\Controllers\API\MatchController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes for FIFA World Cup 2026
|--------------------------------------------------------------------------
*/

// Public routes (no authentication required)
Route::prefix('v1')->group(function () {
    // Public team routes
    Route::get('/teams', [TeamController::class, 'index']);
    Route::get('/teams/{id}', [TeamController::class, 'show']);
    Route::get('/teams/group/{group}', [TeamController::class, 'getByGroup']);

    // Public stadium routes
    Route::get('/stadia', [StadiumController::class, 'index']);
    Route::get('/stadia/{id}', [StadiumController::class, 'show']);

    // Public match routes
    Route::get('/matches', [MatchController::class, 'index']);
    Route::get('/matches/{id}', [MatchController::class, 'show']);
    Route::get('/matches/date/{date}', [MatchController::class, 'getByDate']);
    Route::get('/matches/stage/{stage}', [MatchController::class, 'getByStage']);

    // Auth routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (authentication required)
Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {

    // User profile routes (authenticated users)
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Editor routes (editor and admin access)
    Route::middleware(['editor'])->group(function () {
        // Team management
        Route::post('/teams', [TeamController::class, 'store']);
        Route::put('/teams/{id}', [TeamController::class, 'update']);
        Route::patch('/teams/{id}', [TeamController::class, 'update']);

        // Stadium management
        Route::post('/stadia', [StadiumController::class, 'store']);
        Route::put('/stadia/{id}', [StadiumController::class, 'update']);
        Route::patch('/stadia/{id}', [StadiumController::class, 'update']);

        // Match management
        Route::post('/matches', [MatchController::class, 'store']);
        Route::put('/matches/{id}', [MatchController::class, 'update']);
        Route::patch('/matches/{id}', [MatchController::class, 'update']);
        Route::patch('/matches/{id}/score', [MatchController::class, 'updateScore']);
    });

    // Admin only routes (full access)
    Route::middleware(['admin'])->group(function () {
        // Delete operations
        Route::delete('/teams/{id}', [TeamController::class, 'destroy']);
        Route::delete('/stadia/{id}', [StadiumController::class, 'destroy']);
        Route::delete('/matches/{id}', [MatchController::class, 'destroy']);

        // Bulk operations
        Route::post('/teams/bulk', [TeamController::class, 'bulkStore']);
        Route::post('/matches/bulk', [MatchController::class, 'bulkStore']);

        // Dashboard & analytics
        Route::get('/admin/dashboard', [DashboardController::class, 'index']);
        Route::get('/admin/statistics', [DashboardController::class, 'statistics']);
        Route::get('/admin/users', [DashboardController::class, 'users']);
        Route::put('/admin/users/{id}/role', [DashboardController::class, 'updateUserRole']);

        // Tournament settings
        Route::post('/tournament/generate-fixtures', [MatchController::class, 'generateFixtures']);
        Route::post('/tournament/reset', [MatchController::class, 'resetTournament']);
    });
});
