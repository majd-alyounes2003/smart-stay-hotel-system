<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * كل منطق الحجوزات بمكان واحد، والموقع والـ API بيستخدموه سوا.
 */
class BookingService
{
    /**
     * شرط التداخل: حجزين بيتداخلوا إذا
     * (بداية القديم < نهاية الجديد) و (نهاية القديم > بداية الجديد)
     */
    private function overlapping($query, string $checkIn, string $checkOut)
    {
        return $query->whereIn('status', ['confirmed', 'checked_in'])
            ->whereDate('check_in', '<', $checkOut)
            ->whereDate('check_out', '>', $checkIn);
    }

    /** الغرف الفاضية من نوع معيّن بالفترة المطلوبة */
    public function freeRoomsQuery(int $roomTypeId, string $checkIn, string $checkOut)
    {
        return Room::where('room_type_id', $roomTypeId)
            ->where('status', '!=', 'maintenance')
            ->whereDoesntHave('bookings', fn ($q) => $this->overlapping($q, $checkIn, $checkOut));
    }

    /** أنواع الغرف المتاحة مع عدد الغرف الفاضية من كل نوع */
    public function availableRoomTypes(string $checkIn, string $checkOut, int $guests)
    {
        return RoomType::where('capacity', '>=', $guests)
            ->orderBy('price_per_night')
            ->get()
            ->map(function (RoomType $type) use ($checkIn, $checkOut) {
                $nights = (int) Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
                $type->free_rooms = $this->freeRoomsQuery($type->id, $checkIn, $checkOut)->count();
                $type->nights = (int) $nights;
                $type->total_price = $nights * $type->price_per_night;
                return $type;
            })
            ->filter(fn ($type) => $type->free_rooms > 0)
            ->values();
    }

    /**
     * إنشاء حجز جديد.
     * منستخدم Transaction + lockForUpdate مشان نمنع الحجز المزدوج (Double Booking):
     * لو شخصين حجزوا آخر غرفة بنفس اللحظة، واحد بس بينجح.
     */
    public function create(User $user, int $roomTypeId, string $checkIn, string $checkOut, int $guests): Booking
    {
        $type = RoomType::findOrFail($roomTypeId);

        if ($guests > $type->capacity) {
            throw ValidationException::withMessages(['guests' => __('msg.guests_exceed_capacity', ['capacity' => $type->capacity])]);
        }

        return DB::transaction(function () use ($user, $type, $checkIn, $checkOut, $guests) {
            $room = $this->freeRoomsQuery($type->id, $checkIn, $checkOut)
                ->orderBy('number')
                ->lockForUpdate()
                ->first();

            if (! $room) {
                throw ValidationException::withMessages(['room_type_id' => __('msg.no_rooms_for_dates')]);
            }

            $nights = (int) Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
            $total = $nights * $type->price_per_night;

            $booking = Booking::create([
                'code'       => 'SS-' . strtoupper(Str::random(6)),
                'user_id'    => $user->id,
                'room_id'    => $room->id,
                'check_in'   => $checkIn,
                'check_out'  => $checkOut,
                'guests'     => $guests,
                'status'     => 'confirmed',
                'total_room' => $total,
            ]);

            // أول بند بالفاتورة: تكلفة الإقامة (مع مفتاح ترجمة مشان يبين بكل اللغات)
            $params = ['nights' => $nights, 'room' => $room->number, 'type' => $type->trMap('name')];
            $booking->folioItems()->create([
                'description' => __('folio.stay', i18n_params($params, 'ar'), 'ar'),
                'amount'      => $total,
                'source'      => 'room',
                'meta'        => ['key' => 'folio.stay', 'params' => $params],
            ]);

            return $booking->load('room.roomType');
        });
    }

    public function cancel(Booking $booking): void
    {
        if ($booking->status !== 'confirmed') {
            throw ValidationException::withMessages(['booking' => __('msg.cannot_cancel_after_arrival')]);
        }
        $booking->folioItems()->delete();
        $booking->update(['status' => 'cancelled']);
    }

    public function checkIn(Booking $booking): void
    {
        if ($booking->status !== 'confirmed') {
            throw ValidationException::withMessages(['booking' => __('msg.booking_not_confirmed')]);
        }
        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'checked_in']);
            $booking->room->update(['status' => 'occupied']);
        });
    }

    /** المغادرة: بندفع الفاتورة كاملة، والغرفة بتصير "بحاجة تنظيف" تلقائياً */
    public function checkOut(Booking $booking): void
    {
        if ($booking->status !== 'checked_in') {
            throw ValidationException::withMessages(['booking' => __('msg.guest_not_checked_in')]);
        }
        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'checked_out', 'paid' => true]);
            $booking->room->update(['status' => 'dirty']);
        });
    }
}
