<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register middleware aliases
        $middleware->alias([
            'check_role' => \App\Http\Middleware\CheckRole::class,
            'check_permission' => \App\Http\Middleware\CheckPermission::class,
            'api_throttle' => \App\Http\Middleware\ApiThrottle::class,
            'api_verify_device' => \App\Http\Middleware\VerifyDeviceToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
