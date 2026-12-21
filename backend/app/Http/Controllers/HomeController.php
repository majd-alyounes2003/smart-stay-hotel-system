<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Services\BookingService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::orderBy('price_per_night')->get();
        return view('home', compact('roomTypes'));
    }

    // البحث عن غرف فاضية
    public function search(Request $request, BookingService $service)
    {
        $data = $request->validate([
            'check_in'  => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests'    => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $results = $service->availableRoomTypes($data['check_in'], $data['check_out'], $data['guests']);

        return view('search', ['results' => $results, 'search' => $data]);
    }
}
