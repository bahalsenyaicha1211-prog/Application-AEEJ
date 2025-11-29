<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \Illuminate\Http\Middleware\TrimStrings::class,
        \Illuminate\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    protected $middlewareGroups = [
        'web' => [
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'isPresident'    => \App\Http\Middleware\IsPresident::class,
        'isTresorier'    => \App\Http\Middleware\IsTresorier::class,
        'isCommissaire'  => \App\Http\Middleware\IsCommissaire::class,
        'isChargeOrg'    => \App\Http\Middleware\IsChargerOrg::class,
        'isChargéOrg'    => \App\Http\Middleware\IsChargerOrg::class, // Alias avec accent pour compatibilité
    ];
}
