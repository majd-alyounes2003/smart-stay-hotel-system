<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasTranslations;

    protected $fillable = [
        'menu_category_id', 'name', 'description', 'translations', 'price',
        'allergens', 'image_url', 'is_available', 'is_featured',
    ];

    protected $casts = ['price' => 'float', 'is_available' => 'boolean', 'is_featured' => 'boolean'];

    protected $appends = ['localized_name', 'localized_description', 'localized_allergens'];

    public function category()
    {
        return $this->belongsTo(MenuCategory::class, 'menu_category_id');
    }

    public function allergenList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->allergens))));
    }

    /** Allergens in the request language (known allergens are translated, others kept as typed). */
    public function getLocalizedAllergensAttribute(): ?string
    {
        if (! $this->allergens) {
            return null;
        }

        return implode(' · ', array_map(fn ($a) => allergen_label($a), $this->allergenList()));
    }
}
