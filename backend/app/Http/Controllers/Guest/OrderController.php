<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Services\OrderService;
use Illuminate\Http\Request;

// منيو المطعم وطلبات النزيل من الموقع
class OrderController extends Controller
{
    public function menu(Request $request)
    {
        $categories = MenuCategory::with(['items' => fn ($q) => $q->where('is_available', true)->orderBy('id')])
            ->orderBy('sort')->get();
        $activeBooking = $request->user()?->activeBooking();

        return view('guest.menu', compact('categories', 'activeBooking'));
    }

    public function store(Request $request, OrderService $service)
    {
        // من الفورم بيجي quantities[menu_item_id] = عدد
        $request->validate([
            'quantities'   => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:20'],
            'type'         => ['required', 'in:room_service,table'],
            'table_number' => ['required_if:type,table', 'nullable', 'string', 'max:10'],
            'notes'        => ['nullable', 'string', 'max:255'],
        ]);

        $items = collect($request->input('quantities'))
            ->filter(fn ($qty) => (int) $qty > 0)
            ->map(fn ($qty, $id) => ['menu_item_id' => (int) $id, 'quantity' => (int) $qty])
            ->values()
            ->all();

        if (empty($items)) {
            return back()->withErrors(['items' => __('msg.choose_one_dish')])->withInput();
        }

        $service->create($request->user(), [
            'items'           => $items,
            'type'            => $request->input('type'),
            'table_number'    => $request->input('table_number'),
            'charge_to_room'  => $request->boolean('charge_to_room'),
            'confirm_allergy' => $request->boolean('confirm_allergy'),
            'notes'           => $request->input('notes'),
        ]);

        return redirect()->route('orders.index')->with('success', ['msg.order_sent']);
    }

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items.menuItem')->latest()->get();
        return view('guest.orders', compact('orders'));
    }
}
