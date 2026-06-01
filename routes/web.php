<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\StadiumController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\AuthController;


// CSRF token refresh endpoint
Route::get('/csrf-token', function () {
    return response()->json([
        'csrf_token' => csrf_token()
    ]);
});

// Public route for Vue SPA
Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api|admin).*$');

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::resource('teams', TeamController::class)->names('admin.teams');
        Route::resource('stadia', StadiumController::class)->names('admin.stadia');
        Route::resource('matches', MatchController::class)->names('admin.matches');
    });
});
