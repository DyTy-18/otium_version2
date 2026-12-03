<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * El idioma sale de la dirección: /en y /en/... en inglés, el resto en español.
 *
 * Antes se guardaba en la sesión (cookie) y se adivinaba por país. Google y las IA no ven esa versión,
 * y un rastreador desde EE. UU. podía recibir en inglés una dirección en español.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        App::setLocale($request->segment(1) === 'en' ? 'en' : 'es');

        return $next($request);
    }
}
