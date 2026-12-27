<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\BookingService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::orderBy('price_per_night')->get();
        $featuredDishes = MenuItem::where('is_available', true)
            ->orderByDesc('is_featured')->orderBy('id')->take(4)->get();

        $stats = [
            'room_types' => $roomTypes->count(),
            'rooms'      => Room::count(),
            'dishes'     => MenuItem::where('is_available', true)->count(),
        ];

        return view('home', compact('roomTypes', 'featuredDishes', 'stats'));
    }

    // البحث عن غرف فاضية
    public function search(Request $request, BookingService $service)
    {
        $data = $request->validate([
            'check_in'     => ['required', 'date', 'after_or_equal:today'],
            'check_out'    => ['required', 'date', 'after:check_in', 'before_or_equal:' . now()->addYear()->toDateString()],
            'guests'       => ['required', 'integer', 'min:1', 'max:10'],
            'room_type_id' => ['nullable', 'integer'],
        ]);

        $results = $service->availableRoomTypes($data['check_in'], $data['check_out'], (int) $data['guests']);

        // إذا اختار نوع غرفة معيّن، منحطّو أول شي
        if (! empty($data['room_type_id'])) {
            $results = $results->sortByDesc(fn ($t) => $t->id === (int) $data['room_type_id'])->values();
        }

        return view('search', ['results' => $results, 'search' => $data]);
    }
}
