<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\TableReservation;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\Request;

// صفحة المطعم العامة + حجز طاولة
class RestaurantController extends Controller
{
    public function index()
    {
        $categories = MenuCategory::with(['items' => fn ($q) => $q->where('is_available', true)->orderBy('id')])
            ->orderBy('sort')->get();
        $featured = MenuItem::where('is_available', true)->where('is_featured', true)->orderBy('id')->take(3)->get();
        if ($featured->isEmpty()) {
            $featured = MenuItem::where('is_available', true)->whereNotNull('image_url')->orderBy('id')->take(3)->get();
        }

        return view('restaurant.index', compact('categories', 'featured'));
    }

    public function reserve(Request $request, ReservationService $service)
    {
        // حقل مخفي للحماية من السبام: البشر ما بيعبّوه
        if (filled($request->input('website'))) {
            return redirect()->route('booking', ['tab' => 'table']);
        }

        $data = $request->validate(ReservationService::rules());
        $reservation = $service->create($data, $request->user());

        return redirect()->route('reservation.confirmed')->with('reservation_id', $reservation->id);
    }

    // صفحة التأكيد: بتنفتح بس مباشرة بعد الحجز (رقم الحجز بالجلسة، مو بالرابط)
    public function confirmed(Request $request)
    {
        $reservation = TableReservation::find($request->session()->get('reservation_id'));
        if (! $reservation) {
            return redirect()->route('booking', ['tab' => 'table']);
        }

        return view('restaurant.confirmed', compact('reservation'));
    }

    /** Bookable times between opening and the last seating (1 hour before closing). */
    public static function timeSlots(): array
    {
        $cfg = config('hotel.restaurant');
        $slots = [];
        $t = Carbon::createFromFormat('H:i', $cfg['opens']);
        $last = Carbon::createFromFormat('H:i', $cfg['closes'])->subHour();
        while ($t->lte($last)) {
            $slots[] = $t->format('H:i');
            $t->addMinutes($cfg['slot_minutes']);
        }

        return $slots;
    }
}
