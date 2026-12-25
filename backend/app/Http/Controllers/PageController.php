<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Room;
use App\Models\RoomType;

// الصفحات التعريفية: من نحن، الخدمات، المعرض، اتصل بنا
class PageController extends Controller
{
    public function about()
    {
        $stats = [
            'room_types' => RoomType::count(),
            'rooms'      => Room::count(),
            'dishes'     => MenuItem::where('is_available', true)->count(),
        ];

        return view('pages.about', compact('stats'));
    }

    public function services()
    {
        return view('pages.services', ['services' => config('hotel.services')]);
    }

    public function gallery()
    {
        return view('pages.gallery', ['images' => config('hotel.gallery')]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    // صفحة الحجوزات: حجز غرفة + حجز طاولة بالمطعم
    public function booking(\Illuminate\Http\Request $request)
    {
        return view('pages.booking', [
            'roomTypes' => RoomType::orderBy('price_per_night')->get(),
            'selected'  => (int) $request->query('room'),
            'tab'       => $request->query('tab') === 'table' ? 'table' : 'room',
            'slots'     => RestaurantController::timeSlots(),
        ]);
    }
}
