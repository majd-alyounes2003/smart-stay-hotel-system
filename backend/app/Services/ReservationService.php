<?php

namespace App\Services;

use App\Http\Controllers\RestaurantController;
use App\Models\TableReservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Restaurant table reservations, shared by the website and the API. */
class ReservationService
{
    public static function rules(): array
    {
        $cfg = config('hotel.restaurant');

        return [
            'name'       => ['required', 'string', 'min:2', 'max:100'],
            'email'      => ['required', 'email:rfc', 'max:150'],
            'phone'      => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            'date'       => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . now()->addDays($cfg['max_days_ahead'])->toDateString()],
            'time'       => ['required', 'date_format:H:i', 'in:' . implode(',', RestaurantController::timeSlots())],
            'party_size' => ['required', 'integer', 'min:1', 'max:' . $cfg['max_party']],
            'notes'      => ['nullable', 'string', 'max:500'],
        ];
    }

    public function create(array $data, ?User $user): TableReservation
    {
        // A time that has already passed today cannot be booked.
        if (Carbon::parse("{$data['date']} {$data['time']}")->isPast()) {
            throw ValidationException::withMessages(['time' => __('msg.time_in_past')]);
        }

        return TableReservation::create($data + [
            'code'    => 'RT-' . strtoupper(Str::random(6)),
            'user_id' => $user?->id,
            'status'  => 'pending',
            'locale'  => app()->getLocale(),
        ]);
    }
}
