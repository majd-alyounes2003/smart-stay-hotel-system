<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\RestaurantController;
use App\Models\MenuItem;
use App\Models\Room;
use App\Models\RoomType;

/**
 * Hotel details for the app: contact, hours, services, gallery and images.
 * Texts themselves come from the website's dictionaries (/i18n/{locale}.json),
 * so the app and the website always say the same thing.
 */
class InfoController extends Controller
{
    public function show()
    {
        $locale = app()->getLocale();
        $images = config('hotel.images');

        return response()->json([
            'name'    => config('hotel.name'),
            'address' => config("hotel.address.$locale") ?? config('hotel.address.ar'),
            'contact' => config('hotel.contact'),
            'social'  => array_filter(config('hotel.social', [])),
            'check_in'  => config('hotel.check_in_time'),
            'check_out' => config('hotel.check_out_time'),
            'restaurant' => config('hotel.restaurant') + ['slots' => RestaurantController::timeSlots()],
            'services' => array_keys(config('hotel.services')),
            'gallery'  => collect(config('hotel.gallery'))->map(fn ($g) => [
                'thumb'    => img_url($g[0], 600),
                'url'      => img_url($g[0], 1600, 80),
                'category' => $g[1],
                'caption'  => $g[2],
            ])->values(),
            'gallery_categories' => collect(config('hotel.gallery'))->pluck(1)->unique()->values(),
            'images' => [
                'hero'       => collect($images['hero'])->map(fn ($id) => img_url($id, 1200))->values(),
                'about'      => img_url($images['about'], 1000),
                'restaurant' => img_url($images['restaurant'], 1000),
                'rooms'      => img_url($images['rooms'], 1000),
                'services'   => img_url($images['services'], 1000),
                'contact'    => img_url($images['contact'], 1000),
            ],
            'stats' => [
                'room_types' => RoomType::count(),
                'rooms'      => Room::count(),
                'dishes'     => MenuItem::where('is_available', true)->count(),
            ],
            'dictionary_version' => LocaleController::version(),
        ]);
    }
}
