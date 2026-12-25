<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

// حجوزات النزيل من الموقع
class BookingController extends Controller
{
    public function __construct(private BookingService $service) {}

    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with('room.roomType')->latest()->get();
        return view('guest.bookings', compact('bookings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'check_in'     => ['required', 'date', 'after_or_equal:today'],
            'check_out'    => ['required', 'date', 'after:check_in'],
            'guests'       => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $booking = $this->service->create(
            $request->user(), (int) $data['room_type_id'], $data['check_in'], $data['check_out'], (int) $data['guests']
        );

        return redirect()->route('bookings.show', $booking)
            ->with('success', ['msg.booking_created', ['code' => $booking->code]]);
    }

    // تفاصيل الحجز + الفاتورة الموحّدة
    public function show(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        $booking->load(['room.roomType', 'folioItems']);
        return view('guest.booking-show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        $this->service->cancel($booking);
        return back()->with('success', ['msg.booking_cancelled']);
    }
}
