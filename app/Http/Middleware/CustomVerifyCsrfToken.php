<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CustomVerifyCsrfToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip CSRF verification for API routes
        if ($request->is('api/*')) {
            return $next($request);
        }

        // Skip CSRF for admin login/logout
        if ($request->is('admin/login') || $request->is('admin/logout')) {
            return $next($request);
        }

        // Check if request expects JSON
        if ($request->expectsJson()) {
            return $next($request);
        }

        // Verify CSRF token for other requests
        $token = $request->header('X-CSRF-TOKEN') ?: $request->input('_token');

        if (!$token || $token !== session()->token()) {
            return response()->json([
                'message' => 'CSRF token mismatch.',
                'status' => 419
            ], 419);
        }

        return $next($request);
    }
}
