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
        // Daftarkan middleware 'admin' dengan alias
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
        
        // Opsional: Nonaktifkan ValidatePathEncoding jika masih error
        // $middleware->remove(\Illuminate\Http\Middleware\ValidatePathEncoding::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();