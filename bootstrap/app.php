<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            // Jika yang diakses adalah rute admin, redirect ke admin.login
            if ($request->is('admin/*')) {
                return redirect()->route('admin.login');
            }
            // Untuk rute lain, redirect ke login biasa (yang sekarang di-redirect ke admin.login)
            return redirect()->route('login');
        });
    })->create();
