<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// The hummus dish was seeded with a milkshake photo. Point existing databases at a real hummus photo.
return new class extends Migration
{
    private const OLD = 'https://images.unsplash.com/photo-1577805947697-89e18249d767?w=600';
    private const NEW = 'https://images.unsplash.com/photo-1637949385162-e416fb15b2ce?w=600';

    public function up(): void
    {
        DB::table('menu_items')->where('image_url', self::OLD)->update(['image_url' => self::NEW]);
    }

    public function down(): void
    {
        DB::table('menu_items')->where('image_url', self::NEW)->update(['image_url' => self::OLD]);
    }
};
