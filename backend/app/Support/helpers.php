<?php

/*
|--------------------------------------------------------------------------
| View helpers for the trilingual (AR / EN / FA) interface
|--------------------------------------------------------------------------
| The server renders every page in the visitor's language (so search engines
| and no-JS visitors get real content), and each string also carries its
| translation key so public/js/app.js can switch language instantly in the
| browser using the same lang/*.json dictionaries — one source of truth.
*/

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

if (! function_exists('locales')) {
    /** @return array<string, array{label:string, short:string, dir:string, hreflang:string}> */
    function locales(): array
    {
        return config('hotel.locales');
    }
}

if (! function_exists('locale_dir')) {
    function locale_dir(?string $locale = null): string
    {
        return config('hotel.locales.' . ($locale ?? app()->getLocale()) . '.dir', 'rtl');
    }
}

if (! function_exists('i18n_params')) {
    /**
     * Params may hold plain values or per-locale maps (['ar' => .., 'en' => ..]);
     * the server picks the current locale, the browser keeps the full map.
     */
    function i18n_params(array $params, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return array_map(
            fn ($v) => is_array($v) ? ($v[$locale] ?? reset($v)) : $v,
            $params
        );
    }
}

if (! function_exists('t')) {
    /** Translated, escaped text wrapped in an element the browser can re-translate. */
    function t(string $key, array $params = [], string $tag = 'span', string $class = ''): HtmlString
    {
        $text = e(__($key, i18n_params($params)));
        $attrs = ' data-i18n="' . e($key) . '"';
        if ($params) {
            $attrs .= " data-i18n-params='" . e(json_encode($params, JSON_UNESCAPED_UNICODE)) . "'";
        }
        if ($class !== '') {
            $attrs .= ' class="' . e($class) . '"';
        }

        return new HtmlString("<{$tag}{$attrs}>{$text}</{$tag}>");
    }
}

if (! function_exists('ta')) {
    /**
     * Translated attribute(s), e.g. {{ ta('placeholder', 'form.email') }}
     * or {{ ta(['aria-label' => 'nav.menu', 'title' => 'nav.menu']) }}.
     */
    function ta(string|array $attr, ?string $key = null): HtmlString
    {
        $pairs = is_array($attr) ? $attr : [$attr => $key];
        $out = [];
        foreach ($pairs as $name => $k) {
            $out[] = $name . '="' . e(__($k)) . '" data-i18n-' . $name . '="' . e($k) . '"';
        }

        return new HtmlString(implode(' ', $out));
    }
}

if (! function_exists('tm')) {
    /** A translated database field (room/menu names…) that can switch language in the browser. */
    function tm(Model $model, string $field, string $tag = 'span', string $class = ''): HtmlString
    {
        $map = $model->trMap($field);
        $text = e($map[app()->getLocale()] ?? '');
        $cls = $class !== '' ? ' class="' . e($class) . '"' : '';

        return new HtmlString("<{$tag}{$cls} data-tr='" . e(json_encode($map, JSON_UNESCAPED_UNICODE)) . "'>{$text}</{$tag}>");
    }
}

if (! function_exists('tm_attr')) {
    /** A translated database field as an HTML attribute (e.g. alt text). */
    function tm_attr(string $attr, Model $model, string $field, string $suffix = ''): HtmlString
    {
        $map = array_map(fn ($v) => trim($v . ' ' . $suffix), $model->trMap($field));

        return new HtmlString(
            $attr . '="' . e($map[app()->getLocale()] ?? '') . '" data-tr-' . $attr . "='" . e(json_encode($map, JSON_UNESCAPED_UNICODE)) . "'"
        );
    }
}

if (! function_exists('flash_t')) {
    /** Flash messages are stored as [key, params] so they translate too. */
    function flash_t(mixed $value): HtmlString
    {
        if (is_array($value)) {
            return t($value[0], $value[1] ?? []);
        }

        return new HtmlString(e((string) $value));
    }
}

if (! function_exists('img_url')) {
    /** Optimised Unsplash URL for a photo id at a given width. */
    function img_url(string $id, int $width = 1200, int $quality = 72): string
    {
        if (str_starts_with($id, 'http')) {
            return $id;
        }

        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q={$quality}";
    }
}

if (! function_exists('img_srcset')) {
    function img_srcset(string $id, array $widths = [480, 800, 1200, 1600]): string
    {
        if (str_starts_with($id, 'http')) {
            // Stored URL (e.g. from the database): adjust its width parameter.
            return collect($widths)->map(function ($w) use ($id) {
                $url = preg_replace('/([?&])w=\d+/', '$1w=' . $w, $id);
                if ($url === $id) {
                    $url .= (str_contains($id, '?') ? '&' : '?') . 'w=' . $w;
                }

                return $url . (str_contains($url, 'auto=format') ? '' : '&auto=format&q=72') . " {$w}w";
            })->implode(', ');
        }

        return collect($widths)->map(fn ($w) => img_url($id, $w) . " {$w}w")->implode(', ');
    }
}

if (! function_exists('money')) {
    function money(float|int|string|null $amount, int $decimals = 0): string
    {
        return '$' . number_format((float) $amount, $decimals);
    }
}

if (! function_exists('allergen_key')) {
    /**
     * Allergens can be typed in Arabic, English or Persian (by staff and guests);
     * they are normalised to one canonical key so warnings work across languages.
     */
    function allergen_key(string $raw): string
    {
        static $synonyms = [
            'nuts'      => ['مكسرات', 'فستق', 'لوز', 'جوز', 'nuts', 'nut', 'tree nuts', 'pistachio', 'almond', 'walnut', 'آجیل', 'مغزها', 'پسته', 'بادام', 'گردو'],
            'peanuts'   => ['فول سوداني', 'peanut', 'peanuts', 'بادام زمینی'],
            'milk'      => ['حليب', 'ألبان', 'البان', 'لبن', 'جبن', 'milk', 'dairy', 'lactose', 'شیر', 'لبنیات'],
            'gluten'    => ['غلوتين', 'قمح', 'gluten', 'wheat', 'گلوتن', 'گندم'],
            'sesame'    => ['سمسم', 'طحينة', 'sesame', 'tahini', 'کنجد'],
            'fish'      => ['سمك', 'fish', 'ماهی'],
            'eggs'      => ['بيض', 'egg', 'eggs', 'تخم مرغ', 'تخم‌مرغ'],
            'shellfish' => ['قشريات', 'ثمار البحر', 'shellfish', 'shrimp', 'میگو', 'صدف'],
            'soy'       => ['صويا', 'soy', 'soya', 'سویا'],
        ];

        $needle = mb_strtolower(trim($raw));
        foreach ($synonyms as $key => $words) {
            if (in_array($needle, $words, true)) {
                return $key;
            }
        }

        return $needle;
    }
}

if (! function_exists('allergen_label')) {
    function allergen_label(string $raw, ?string $locale = null): string
    {
        $key = allergen_key($raw);
        $tkey = "allergen.{$key}";
        $label = __($tkey, [], $locale);

        return $label === $tkey ? trim($raw) : $label;
    }
}

if (! function_exists('tmap')) {
    /** Render a ready per-locale map (['ar' => .., 'en' => .., 'fa' => ..]) as switchable text. */
    function tmap(array $map, string $tag = 'span', string $class = ''): HtmlString
    {
        $cls = $class !== '' ? ' class="' . e($class) . '"' : '';

        return new HtmlString("<{$tag}{$cls} data-tr='" . e(json_encode($map, JSON_UNESCAPED_UNICODE)) . "'>" . e($map[app()->getLocale()] ?? '') . "</{$tag}>");
    }
}

if (! function_exists('allergen_map')) {
    /** Comma-separated allergens in every language, for switchable display. */
    function allergen_map(?string $allergens): array
    {
        $list = array_values(array_filter(array_map('trim', explode(',', (string) $allergens))));
        $map = [];
        foreach (array_keys(config('hotel.locales')) as $locale) {
            $map[$locale] = implode(' · ', array_map(fn ($a) => allergen_label($a, $locale), $list));
        }

        return $map;
    }
}

if (! function_exists('confirm_attrs')) {
    /** Attributes for <form> elements that ask for confirmation in the current language. */
    function confirm_attrs(string $key, array $params = []): HtmlString
    {
        $html = 'data-confirm="' . e($key) . '" data-confirm-text="' . e(__($key, i18n_params($params))) . '"';
        if ($params) {
            $html .= " data-confirm-params='" . e(json_encode($params, JSON_UNESCAPED_UNICODE)) . "'";
        }

        return new HtmlString($html);
    }
}
