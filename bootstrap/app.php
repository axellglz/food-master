<?php

use App\Http\Middleware\ForzarHttps;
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
        # Si alguien sin sesión entra a una ruta protegida con 'auth', se le manda al login del admin
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        # Va al final de los globales para ejecutarse después de TrustProxies
        $middleware->append(ForzarHttps::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
