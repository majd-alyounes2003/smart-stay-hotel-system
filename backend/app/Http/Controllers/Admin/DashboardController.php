<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

// لوحة الإحصائيات للمدير
class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth();

        $totalRooms = Room::count();
        $occupied = Room::where('status', 'occupied')->count();

        // حجوزات الشهر (غير الملغاة)
        $monthBookings = Booking::where('status', '!=', 'cancelled')
            ->whereDate('check_in', '>=', $monthStart->toDateString())->get();

        $roomRevenue = $monthBookings->sum('total_room');
        $nightsSold = $monthBookings->sum(fn ($b) => $b->nights);
        $daysSoFar = now()->day;

        $stats = [
            'total_rooms'    => $totalRooms,
            'occupied'       => $occupied,
            // نسبة الإشغال = الغرف المشغولة ÷ كل الغرف
            'occupancy_rate' => $totalRooms ? round($occupied / $totalRooms * 100, 1) : 0,
            'arrivals'       => Booking::whereDate('check_in', $today)->where('status', 'confirmed')->count(),
            'departures'     => Booking::whereDate('check_out', $today)->where('status', 'checked_in')->count(),
            'room_revenue'   => $roomRevenue,
            // ADR = متوسط سعر الليلة المباعة
            'adr'            => $nightsSold ? round($roomRevenue / $nightsSold, 2) : 0,
            // RevPAR = إيراد الغرف ÷ (عدد الغرف × عدد الأيام)
            'revpar'         => $totalRooms ? round($roomRevenue / ($totalRooms * $daysSoFar), 2) : 0,
            'restaurant_revenue' => Order::where('status', '!=', 'cancelled')
                ->where('created_at', '>=', $monthStart)->sum('total'),
            'active_orders'  => Order::whereIn('status', ['new', 'preparing', 'ready'])->count(),
        ];

        // الأطباق الأكثر طلباً
        $topDishes = OrderItem::select('menu_item_id', DB::raw('SUM(quantity) as qty'))
            ->groupBy('menu_item_id')->orderByDesc('qty')->with('menuItem')->take(5)->get();

        // مبيعات المطعم آخر 7 أيام (للرسم البياني)
        $salesChart = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo)->toDateString();
            return [
                'date'  => $date,
                'total' => (float) Order::where('status', '!=', 'cancelled')->whereDate('created_at', $date)->sum('total'),
            ];
        });

        $latestBookings = Booking::with(['user', 'room'])->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'topDishes', 'salesChart', 'latestBookings'));
    }
}
