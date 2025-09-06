<?php

namespace app\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;



class Kernel extends HttpKernel
{
    // ... other properties

    /**
     * The application's route middleware aliases.
     *
     * These aliases may be used to specify middleware to apply to
     * routes instead of requiring the full class name.
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [ // Or just $alias in Laravel 11+
        'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'precognitive' => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

    ];


}