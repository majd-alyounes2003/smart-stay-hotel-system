<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

// إدارة الحجوزات للاستقبال: الوصول والمغادرة
class BookingController extends Controller
{
    public function __construct(private BookingService $service) {}

    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room.roomType'])->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($q = $request->query('q')) {
            $query->where(fn ($w) => $w->where('code', 'like', "%$q%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%")));
        }

        $bookings = $query->paginate(15)->withQueryString();
        return view('admin.bookings', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room.roomType', 'folioItems', 'orders.items.menuItem']);
        return view('admin.booking-show', compact('booking'));
    }

    public function checkIn(Booking $booking)
    {
        $this->service->checkIn($booking);
        return back()->with('success', ['msg.checked_in', ['name' => $booking->user->name]]);
    }

    public function checkOut(Booking $booking)
    {
        $this->service->checkOut($booking);
        return back()->with('success', ['msg.checked_out', ['total' => money($booking->folio_total, 2)]]);
    }
}
