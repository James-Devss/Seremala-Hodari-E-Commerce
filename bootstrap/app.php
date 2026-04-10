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
        
        // 1. Trust Render's reverse proxies to fix insecure form submissions (HTTPS fix)
        $middleware->trustProxies(at: '*');
        
        // 2. Register our new Admin Middleware alias
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // 3. Tell Laravel to let Safaricom's POST request through without blocking it
        $middleware->validateCsrfTokens(except: [
            'mpesa/callback',
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();