<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * منطق طلبات المطعم: حساب المجموع، تحذير الحساسية، والإضافة على فاتورة الغرفة.
 */
class OrderService
{
    /**
     * @param array $items  [['menu_item_id' => 1, 'quantity' => 2, 'notes' => 'بدون بصل'], ...]
     */
    public function create(User $user, array $data): Order
    {
        $items = collect($data['items']);
        $menuItems = MenuItem::whereIn('id', $items->pluck('menu_item_id'))->get()->keyBy('id');

        // 1) التأكد إنو كل الأطباق متوفرة
        foreach ($items as $row) {
            $menuItem = $menuItems[$row['menu_item_id']] ?? null;
            if (! $menuItem || ! $menuItem->is_available) {
                throw ValidationException::withMessages(['items' => __('msg.dish_unavailable')]);
            }
        }

        // 2) تحذير الحساسية: إذا الطبق فيه مادة النزيل عندو حساسية منها
        // (المقارنة بمفاتيح موحّدة، فبتشتغل حتى لو الحساسية مكتوبة بلغة تانية)
        $userAllergies = $user->allergyKeys();
        if (! empty($userAllergies) && empty($data['confirm_allergy'])) {
            $warnings = [];
            foreach ($menuItems as $menuItem) {
                $common = array_intersect($userAllergies, array_map('allergen_key', $menuItem->allergenList()));
                if ($common) {
                    $warnings[] = __('msg.allergy_item', [
                        'dish'      => $menuItem->tr('name'),
                        'allergens' => implode(' · ', array_map('allergen_label', $common)),
                    ]);
                }
            }
            if ($warnings) {
                throw ValidationException::withMessages([
                    'allergy' => __('msg.allergy_warning', ['details' => implode(' | ', $warnings)]),
                ]);
            }
        }

        // 3) إذا بدو يضيفها عالغرفة، لازم يكون ساكن حالياً
        $booking = null;
        if (! empty($data['charge_to_room'])) {
            $booking = $user->activeBooking();
            if (! $booking) {
                throw ValidationException::withMessages([
                    'charge_to_room' => __('msg.no_active_stay'),
                ]);
            }
        }

        if ($data['type'] === 'room_service' && ! $booking) {
            $booking = $user->activeBooking();
            if (! $booking) {
                throw ValidationException::withMessages(['type' => __('msg.room_service_guests_only')]);
            }
        }

        return DB::transaction(function () use ($user, $data, $items, $menuItems, $booking) {
            $order = Order::create([
                'user_id'        => $user->id,
                'booking_id'     => $booking?->id,
                'type'           => $data['type'],
                'table_number'   => $data['table_number'] ?? null,
                'status'         => 'new',
                'charge_to_room' => ! empty($data['charge_to_room']),
                'notes'          => $data['notes'] ?? null,
            ]);

            $total = 0;
            foreach ($items as $row) {
                $menuItem = $menuItems[$row['menu_item_id']];
                $order->items()->create([
                    'menu_item_id' => $menuItem->id,
                    'quantity'     => $row['quantity'],
                    'unit_price'   => $menuItem->price,
                    'notes'        => $row['notes'] ?? null,
                ]);
                $total += $menuItem->price * $row['quantity'];
            }
            $order->update(['total' => $total]);

            // 4) "أضف إلى فاتورة الغرفة": هون بينربط المطعم بالفندق
            if ($order->charge_to_room) {
                $params = ['id' => $order->id];
                $key = $order->type === 'room_service' ? 'folio.room_service' : 'folio.restaurant';
                $booking->folioItems()->create([
                    'description' => __($key, $params, 'ar'),
                    'amount'      => $total,
                    'source'      => 'restaurant',
                    'meta'        => ['key' => $key, 'params' => $params, 'order_id' => $order->id],
                ]);
            }

            return $order->load('items.menuItem');
        });
    }

    /** المطبخ بيغيّر حالة الطلب */
    public function updateStatus(Order $order, string $status): void
    {
        if ($status === 'cancelled' && $order->charge_to_room && $order->booking) {
            // إذا انلغى الطلب منشيلو من فاتورة الغرفة
            $order->booking->folioItems()
                ->where('source', 'restaurant')
                ->where(fn ($q) => $q->where('meta->order_id', $order->id)
                    ->orWhere('description', 'like', "طلب مطعم #{$order->id} %"))
                ->delete();
        }
        $order->update(['status' => $status]);
    }
}
