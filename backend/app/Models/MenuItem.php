<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'menu_category_id', 'name', 'description', 'price',
        'allergens', 'image_url', 'is_available',
    ];

    protected $casts = ['price' => 'float', 'is_available' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(MenuCategory::class, 'menu_category_id');
    }

    public function allergenList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->allergens))));
    }
}
