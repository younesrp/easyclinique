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
    ->withMiddleware(function (Middleware $middleware) {
        // Restrict all access to local network only
        $middleware->prepend(\App\Http\Middleware\RestrictToLan::class);

        // Add audit logging to web routes
        $middleware->web(append: [
            \App\Http\Middleware\AuditActivity::class,
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'lan' => \App\Http\Middleware\RestrictToLan::class,
            'audit' => \App\Http\Middleware\AuditActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
