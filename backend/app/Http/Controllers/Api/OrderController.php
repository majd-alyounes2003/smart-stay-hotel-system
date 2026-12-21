<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->orders()->with('items.menuItem')->latest()->get()
        );
    }

    public function store(Request $request, OrderService $service)
    {
        $data = $request->validate([
            'items'                => ['required', 'array', 'min:1'],
            'items.*.menu_item_id' => ['required', 'exists:menu_items,id'],
            'items.*.quantity'     => ['required', 'integer', 'min:1', 'max:20'],
            'items.*.notes'        => ['nullable', 'string', 'max:100'],
            'type'                 => ['required', 'in:room_service,table'],
            'table_number'         => ['required_if:type,table', 'nullable', 'string', 'max:10'],
            'charge_to_room'       => ['boolean'],
            'confirm_allergy'      => ['boolean'],
            'notes'                => ['nullable', 'string', 'max:255'],
        ]);

        return response()->json($service->create($request->user(), $data), 201);
    }
}
