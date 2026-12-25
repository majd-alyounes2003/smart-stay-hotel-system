<?php

namespace App\Models\Concerns;

/**
 * Database content (room types, dishes, menu categories) keeps its original
 * Arabic text in the regular columns and optional English / Persian versions
 * in a JSON "translations" column: {"en": {"name": ".."}, "fa": {"name": ".."}}.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(['translations' => 'array']);
    }

    /** The field in the given (or current) language, falling back to the original text. */
    public function tr(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->translations[$locale][$field] ?? null;

        return filled($value) ? $value : $this->getAttribute($field);
    }

    /** The field in every supported language: ['ar' => .., 'en' => .., 'fa' => ..]. */
    public function trMap(string $field): array
    {
        $map = [];
        foreach (array_keys(config('hotel.locales')) as $locale) {
            $map[$locale] = (string) $this->tr($field, $locale);
        }

        return $map;
    }

    /** Name in the request language, exposed to the API as "localized_name". */
    public function getLocalizedNameAttribute(): ?string
    {
        return $this->tr('name');
    }

    public function getLocalizedDescriptionAttribute(): ?string
    {
        return $this->tr('description');
    }
}
