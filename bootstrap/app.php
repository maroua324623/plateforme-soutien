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
        // Aliases pour les middlewares (utilisés dans les routes)
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'role' => \App\Http\Middleware\CheckRole::class,  // ← AJOUTE CECI SI CE N'EST PAS DÉJÀ FAIT
        ]);

        // Middleware appliqués à TOUTES les requêtes web
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,  // ← AJOUTE CECI
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
