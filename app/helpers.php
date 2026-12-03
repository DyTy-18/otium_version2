<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('lroute')) {
    /**
     * route() que respeta el idioma: en una página en inglés devuelve la versión /en/... de la ruta
     * si existe ("en." + nombre), y si no, la página en español.
     */
    function lroute(string $name, mixed $parameters = []): string
    {
        if (app()->getLocale() === 'en' && Route::has('en.' . $name)) {
            return route('en.' . $name, $parameters);
        }

        return route($name, $parameters);
    }
}

if (! function_exists('route_pair')) {
    /**
     * Nombres de ruta de la página actual en cada idioma: ['es' => ..., 'en' => ...] (null si no tiene par).
     */
    function route_pair(?string $current = null): array
    {
        $current ??= Route::currentRouteName();

        if (! $current) {
            return ['es' => null, 'en' => null];
        }

        if (str_starts_with($current, 'en.')) {
            $es = substr($current, 3);

            return ['es' => Route::has($es) ? $es : null, 'en' => $current];
        }

        return ['es' => $current, 'en' => Route::has('en.' . $current) ? 'en.' . $current : null];
    }
}

if (! function_exists('localized_urls')) {
    /**
     * Direcciones de la página actual en cada idioma, con los mismos parámetros (p. ej. el slug de un artículo):
     * ['es' => url|null, 'en' => url|null].
     */
    function localized_urls(): array
    {
        $parameters = request()->route()?->parameters() ?? [];

        return array_map(fn ($name) => $name ? route($name, $parameters) : null, route_pair());
    }
}
