<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Services\BookingService;

// صفحات الغرف العامة: القائمة والتفاصيل
class RoomController extends Controller
{
    public function index(BookingService $service)
    {
        $roomTypes = RoomType::withCount('rooms')->orderBy('price_per_night')->get();
        $tonight = $this->availableTonight($service, $roomTypes);

        return view('rooms.index', compact('roomTypes', 'tonight'));
    }

    public function show(RoomType $roomType, BookingService $service)
    {
        $roomType->loadCount('rooms');
        $tonight = $this->availableTonight($service, collect([$roomType]));
        $others = RoomType::where('id', '!=', $roomType->id)->orderBy('price_per_night')->take(2)->get();

        return view('rooms.show', [
            'room'    => $roomType,
            'freeTonight' => $tonight[$roomType->id] ?? 0,
            'others'  => $others,
        ]);
    }

    /** Free rooms of each type for tonight → tomorrow. */
    private function availableTonight(BookingService $service, $types): array
    {
        $in = now()->toDateString();
        $out = now()->addDay()->toDateString();

        return $types->mapWithKeys(fn ($t) => [$t->id => $service->freeRoomsQuery($t->id, $in, $out)->count()])->all();
    }
}
