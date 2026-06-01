<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Don't encrypt these cookies
        'sidebar_state',
        'user_preferences',
        'theme',
    ];

    /**
     * Indicates if cookies should be serialized.
     *
     * @var bool
     */
    protected static $serialize = true;

    /**
     * Add a cookie to the list of cookies that should not be encrypted.
     *
     * @param  string  $name
     * @return void
     */
    public static function except(string $name): void
    {
        static::$except[] = $name;
    }

    /**
     * Determine if the cookie should be encrypted.
     *
     * @param  string  $name
     * @return bool
     */
    protected function shouldEncrypt($name)
    {
        // Check if cookie is in the except list
        if (in_array($name, $this->except)) {
            return false;
        }

        // For API tokens, don't encrypt (handled by Sanctum)
        if (str_starts_with($name, 'api_token')) {
            return false;
        }

        // For session cookies, always encrypt
        if ($name === config('session.cookie')) {
            return true;
        }

        return parent::shouldEncrypt($name);
    }

    /**
     * Encrypt the cookies.
     *
     * @param  \Symfony\Component\HttpFoundation\Response  $response
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function encrypt($response)
    {
        // For API responses, skip cookie encryption
        if (request()->expectsJson() || request()->is('api/*')) {
            return $response;
        }

        return parent::encrypt($response);
    }

    /**
     * Decrypt the cookies.
     *
     * @param  \Symfony\Component\HttpFoundation\Request  $request
     * @return \Symfony\Component\HttpFoundation\Request
     */
    protected function decrypt($request)
    {
        // For API requests, skip cookie decryption
        if ($request->expectsJson() || $request->is('api/*')) {
            return $request;
        }

        return parent::decrypt($request);
    }
}
