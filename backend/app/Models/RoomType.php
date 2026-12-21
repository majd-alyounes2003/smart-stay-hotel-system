<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = ['name', 'description', 'price_per_night', 'capacity', 'image_url'];

    protected $casts = ['price_per_night' => 'float', 'capacity' => 'integer'];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
