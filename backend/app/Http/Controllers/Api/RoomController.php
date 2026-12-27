<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Services\BookingService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /** Every room type, with how many rooms are free tonight. */
    public function types(BookingService $service)
    {
        $types = RoomType::withCount('rooms')->orderBy('price_per_night')->get();

        return response()->json($types->map(fn (RoomType $t) => $this->withTonight($t, $service)));
    }

    public function show(RoomType $roomType, BookingService $service)
    {
        $roomType->loadCount('rooms');

        return response()->json($this->withTonight($roomType, $service));
    }

    public function available(Request $request, BookingService $service)
    {
        $data = $request->validate([
            'check_in'  => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests'    => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        return response()->json(
            $service->availableRoomTypes($data['check_in'], $data['check_out'], (int) $data['guests'])
        );
    }

    private function withTonight(RoomType $type, BookingService $service): array
    {
        $free = $service->freeRoomsQuery($type->id, now()->toDateString(), now()->addDay()->toDateString())->count();

        return $type->toArray() + ['free_tonight' => $free];
    }
}
