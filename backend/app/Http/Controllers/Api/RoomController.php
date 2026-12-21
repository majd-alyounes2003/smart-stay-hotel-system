<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Services\BookingService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function types()
    {
        return response()->json(RoomType::orderBy('price_per_night')->get());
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
}
