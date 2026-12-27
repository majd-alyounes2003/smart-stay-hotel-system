<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'description', 'translations', 'price_per_night', 'capacity', 'amenities', 'image_url'];

    protected $casts = ['price_per_night' => 'float', 'capacity' => 'integer', 'amenities' => 'array'];

    protected $appends = ['localized_name', 'localized_description'];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
