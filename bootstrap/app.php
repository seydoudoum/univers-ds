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
        
        // ⚠️ LIGNE CRUCIALE POUR UPPCODER (proxy HTTPS)
        $middleware->trustProxies(at: '*');

        // 1. Alias pour le middleware admin
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);

        // 2. Redirige les invités vers la page de connexion admin
        $middleware->redirectGuestsTo('/admin/connexion');

        // 3. Middleware de log de visites
        $middleware->web(append: [
            \App\Http\Middleware\LogVisitorActivity::class,
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();