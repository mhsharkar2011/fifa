<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Exclude API routes from CSRF protection
        'api/*',
        'admin/login',
        'admin/logout',
        'admin/register',

        // Exclude webhook routes if any
        'stripe/*',
        'paypal/*',

        // Exclude specific admin API routes
        'admin/teams',
        'admin/teams/*',
        'admin/stadia',
        'admin/stadia/*',
        'admin/matches',
        'admin/matches/*',
        'admin/dashboard',
        'admin/statistics',
        'admin/groups',
    ];

    /**
     * Determine if the session and input CSRF tokens match.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function tokensMatch($request)
    {
        // If request is from API or expects JSON, skip CSRF check
        if ($request->is('api/*') || $request->expectsJson()) {
            return true;
        }

        return parent::tokensMatch($request);
    }

    /**
     * Get the CSRF token from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function getTokenFromRequest($request)
    {
        // Check for token in header first
        $token = $request->header('X-CSRF-TOKEN');

        if (!$token) {
            $token = $request->header('X-XSRF-TOKEN');
        }

        if (!$token) {
            $token = $request->input('_token');
        }

        return $token;
    }
}
