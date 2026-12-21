<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'translations', 'sort'];

    protected $appends = ['localized_name'];

    public function items()
    {
        return $this->hasMany(MenuItem::class);
    }
}
