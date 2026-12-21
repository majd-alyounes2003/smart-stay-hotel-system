<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

// شاشة المطبخ (Kitchen Display System)
class KitchenController extends Controller
{
    public function index()
    {
        return view('kitchen.index');
    }

    // الصفحة بتطلب هاد كل 5 ثواني مشان تتحدّث لحالها
    public function orders()
    {
        $orders = Order::with(['items.menuItem', 'user', 'booking.room'])
            ->whereIn('status', ['new', 'preparing', 'ready'])
            ->oldest()
            ->get()
            ->map(fn (Order $o) => [
                'id'           => $o->id,
                'status'       => $o->status,
                'type_label'   => $o->type_label,
                'type'         => $o->type,
                'table'        => $o->table_number,
                'room'         => $o->booking?->room?->number,
                'guest'        => $o->user?->name,
                'notes'        => $o->notes,
                'minutes'      => (int) $o->created_at->diffInMinutes(now()),
                'items'        => $o->items->map(fn ($i) => [
                    'name' => $i->menuItem->trMap('name'), 'qty' => $i->quantity, 'notes' => $i->notes,
                ]),
            ]);

        return response()->json($orders);
    }

    public function updateStatus(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate(['status' => ['required', 'in:new,preparing,ready,delivered,cancelled']]);
        $service->updateStatus($order, $data['status']);
        return response()->json(['ok' => true]);
    }
}
