<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

// حالة الغرف (التنظيف والصيانة)
class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')->orderBy('number')->get();
        return view('admin.rooms', compact('rooms'));
    }

    public function updateStatus(Request $request, Room $room)
    {
        $data = $request->validate(['status' => ['required', 'in:' . implode(',', array_keys(Room::STATUSES))]]);
        $room->update($data);
        return back()->with('success', ['msg.room_status_updated', ['room' => $room->number, 'status' => $this->statusMap($room->status)]]);
    }

    /** Status label in every language, so the confirmation message can switch language too. */
    private function statusMap(string $status): array
    {
        return collect(array_keys(config('hotel.locales')))
            ->mapWithKeys(fn ($l) => [$l => __(Room::STATUSES[$status], [], $l)])->all();
    }
}
