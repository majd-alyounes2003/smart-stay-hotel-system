<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Picks the interface language for every request:
 *   1. ?lang=xx in the URL (used by hreflang links and the no-JS switcher)
 *   2. the "locale" cookie written by the language switcher
 *   3. the Accept-Language header (browsers and the Flutter app)
 *   4. the default (first configured) language
 */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $supported = array_keys(config('hotel.locales'));
        $fromQuery = $request->query('lang');

        $locale = collect([
            is_string($fromQuery) ? $fromQuery : null,
            $request->cookie('locale'),
            $request->getPreferredLanguage($supported),
        ])->first(fn ($l) => is_string($l) && in_array($l, $supported, true)) ?? $supported[0];

        app()->setLocale($locale);

        $response = $next($request);

        if (is_string($fromQuery) && in_array($fromQuery, $supported, true) && ! $request->expectsJson()) {
            Cookie::queue(cookie('locale', $locale, 60 * 24 * 365, null, null, null, false, false, 'lax'));
        }

        if (method_exists($response, 'header')) {
            $response->header('Content-Language', $locale);
        }

        return $response;
    }
}
