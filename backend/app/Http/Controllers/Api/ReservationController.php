<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReservationService;
use Illuminate\Http\Request;

/** Restaurant table reservations from the app (signing in is optional). */
class ReservationController extends Controller
{
    public function store(Request $request, ReservationService $service)
    {
        $data = $request->validate(ReservationService::rules());
        $reservation = $service->create($data, $request->user('sanctum'));

        return response()->json($reservation, 201);
    }

    public function index(Request $request)
    {
        return response()->json(
            $request->user()->tableReservations()->latest('date')->latest('time')->get()
        );
    }
}
