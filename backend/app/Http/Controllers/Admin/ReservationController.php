<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TableReservation;
use Illuminate\Http\Request;

// حجوزات طاولات المطعم (للاستقبال والإدارة)
class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = TableReservation::query()->orderByDesc('date')->orderBy('time');
        if (array_key_exists($status = (string) $request->query('status'), TableReservation::STATUSES)) {
            $query->where('status', $status);
        }

        $reservations = $query->paginate(20)->withQueryString();
        return view('admin.reservations', compact('reservations'));
    }

    public function updateStatus(Request $request, TableReservation $reservation)
    {
        $data = $request->validate(['status' => ['required', 'in:' . implode(',', array_keys(TableReservation::STATUSES))]]);
        $reservation->update($data);
        return back()->with('success', ['msg.reservation_updated', ['code' => $reservation->code]]);
    }
}
