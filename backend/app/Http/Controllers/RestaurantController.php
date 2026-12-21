<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\TableReservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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

    public function reserve(Request $request)
    {
        // حقل مخفي للحماية من السبام: البشر ما بيعبّوه
        if (filled($request->input('website'))) {
            return redirect()->route('booking', ['tab' => 'table']);
        }

        $cfg = config('hotel.restaurant');
        $data = $request->validate([
            'name'       => ['required', 'string', 'min:2', 'max:100'],
            'email'      => ['required', 'email:rfc', 'max:150'],
            'phone'      => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            'date'       => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . now()->addDays($cfg['max_days_ahead'])->toDateString()],
            'time'       => ['required', 'date_format:H:i', 'in:' . implode(',', self::timeSlots())],
            'party_size' => ['required', 'integer', 'min:1', 'max:' . $cfg['max_party']],
            'notes'      => ['nullable', 'string', 'max:500'],
        ]);

        // ما منقبل وقت فات اليوم
        if (Carbon::parse("{$data['date']} {$data['time']}")->isPast()) {
            throw ValidationException::withMessages(['time' => __('msg.time_in_past')]);
        }

        $reservation = TableReservation::create($data + [
            'code'    => 'RT-' . strtoupper(Str::random(6)),
            'user_id' => $request->user()?->id,
            'status'  => 'pending',
            'locale'  => app()->getLocale(),
        ]);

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
