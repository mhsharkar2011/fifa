<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;

// CSRF token refresh endpoint
Route::get('/csrf-token', function () {
    return response()->json([
        'csrf_token' => csrf_token()
    ]);
});

// Admin authentication routes (must be before catch-all route)
Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

// Catch-all route for Vue SPA (must be last)
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
