<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Don't redirect API requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return null;
        }

        // Don't redirect admin API requests
        if ($request->is('admin/*') && !$request->is('admin/login')) {
            return null;
        }

        // For web routes, redirect to login
        if (!$request->expectsJson()) {
            return route('login');
        }

        return null;
    }
}
