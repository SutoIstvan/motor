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
        // кнопка «Отписаться» почтового клиента (RFC 8058) шлёт POST без CSRF-токена
        'hirlevel/leiratkozas/*/one-click',
    ];
}
