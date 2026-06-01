<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\StadiumController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StatisticsController;

// Public API routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected API routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::put('/user/password', [AuthController::class, 'changePassword']);

    // Admin only routes
    Route::middleware(['role:admin,editor'])->group(function () {
        // Dashboard
        Route::get('/admin/dashboard', [DashboardController::class, 'getStats']);

        // Teams
        Route::get('/admin/teams', [TeamController::class, 'index']);
        Route::post('/admin/teams', [TeamController::class, 'store']);
        Route::put('/admin/teams/{team}', [TeamController::class, 'update']);
        Route::delete('/admin/teams/{team}', [TeamController::class, 'destroy']);

        // Stadiums
        Route::get('/admin/stadiums', [StadiumController::class, 'index']);
        Route::post('/admin/stadiums', [StadiumController::class, 'store']);
        Route::put('/admin/stadiums/{stadium}', [StadiumController::class, 'update']);
        Route::delete('/admin/stadiums/{stadium}', [StadiumController::class, 'destroy']);

        // Matches
        Route::get('/admin/matches', [MatchController::class, 'index']);
        Route::post('/admin/matches', [MatchController::class, 'store']);
        Route::put('/admin/matches/{match}', [MatchController::class, 'update']);
        Route::delete('/admin/matches/{match}', [MatchController::class, 'destroy']);

        // Statistics
        Route::get('/admin/statistics', [StatisticsController::class, 'index']);
        Route::get('/admin/groups', [StatisticsController::class, 'groups']);
    });
});
