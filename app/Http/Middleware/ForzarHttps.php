<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForzarHttps
{
    /**
     * Redirige HTTP a HTTPS y pide al navegador que use siempre HTTPS (HSTS).
     */
    public function handle(Request $request, Closure $next): Response
    {
        # '/up' se deja pasar: los hostings suelen comprobarla por HTTP interno
        if (! config('app.force_https') || $request->is('up')) {
            return $next($request);
        }

        if (! $request->secure()) {
            # 308 conserva el método y los datos del formulario (un 301 convertiría el POST en GET)
            return redirect()->secure($request->getRequestUri(), 308);
        }

        $response = $next($request);
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000');

        return $response;
    }
}
