<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /** No-JavaScript fallback for the language switcher. */
    public function switch(Request $request, string $locale)
    {
        abort_unless(array_key_exists($locale, config('hotel.locales')), 404);

        $back = url()->previous();
        if (parse_url($back, PHP_URL_HOST) !== $request->getHost()) {
            $back = route('home');
        }

        return redirect($back)->withCookie(cookie('locale', $locale, 60 * 24 * 365, null, null, null, false, false, 'lax'));
    }

    /**
     * The interface dictionary (lang/{locale}.json) for instant switching in the browser.
     * Cached by the browser; the URL carries a version so edits are picked up.
     */
    public function dictionary(string $locale)
    {
        abort_unless(array_key_exists($locale, config('hotel.locales')), 404);
        $path = lang_path("{$locale}.json");

        return response()->file($path, [
            'Content-Type'  => 'application/json; charset=utf-8',
            'Cache-Control' => 'public, max-age=604800, immutable',
        ]);
    }

    public static function version(): string
    {
        return substr(md5(implode('|', array_map(
            fn ($l) => @filemtime(lang_path("{$l}.json")),
            array_keys(config('hotel.locales'))
        ))), 0, 8);
    }
}
