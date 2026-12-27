<?php

namespace App\Support;

/**
 * Rutele citite de roboți (robots.txt, sitemap, health, llms.txt) nu pornesc o sesiune: altfel fiecare cerere a unui
 * crawler ar adăuga un rând în tabela de sesiuni și un cookie inutil.
 */
class Stateless
{
    public const MIDDLEWARE = [
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    ];
}
