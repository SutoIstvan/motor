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
        // ставятся/читаются из JS (баннер согласия), значения валидируются по белому списку
        \App\Support\CookieConsent::COOKIE,
        \App\Support\CookieConsent::MOTORS_VIEW,
        \App\Support\CookieConsent::MOTORS_PER_PAGE,
        \App\Support\CookieConsent::MOTORS_ORDER,
    ];
}
