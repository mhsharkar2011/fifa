<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cookie;

class CookieHelper
{
    /**
     * Set a secure cookie
     */
    public static function setSecureCookie($name, $value, $minutes = 120)
    {
        return Cookie::queue($name, $value, $minutes, '/', null, true, true);
    }

    /**
     * Get a cookie value
     */
    public static function getCookie($name, $default = null)
    {
        return Cookie::get($name, $default);
    }

    /**
     * Delete a cookie
     */
    public static function deleteCookie($name)
    {
        return Cookie::queue(Cookie::forget($name));
    }

    /**
     * Set API cookie (not encrypted)
     */
    public static function setApiCookie($name, $value, $minutes = 120)
    {
        return Cookie::queue($name, $value, $minutes, '/', null, false, false);
    }
}
