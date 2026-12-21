<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\MenuCategory;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;

// بيانات تجريبية مشان تجرّب النظام فوراً
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== المستخدمين (كلمة السر لكلن: password) =====
        User::create(['name' => 'مدير الفندق', 'email' => 'admin@smartstay.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'موظف الاستقبال', 'email' => 'reception@smartstay.test', 'password' => 'password', 'role' => 'receptionist']);
        User::create(['name' => 'الشيف', 'email' => 'chef@smartstay.test', 'password' => 'password', 'role' => 'chef']);
        $guest = User::create([
            'name' => 'نزيل تجريبي', 'email' => 'guest@smartstay.test', 'password' => 'password',
            'role' => 'guest', 'phone' => '0999999999', 'allergies' => 'مكسرات',
        ]);

        // ===== أنواع الغرف =====
        $single = RoomType::create([
            'name' => 'غرفة مفردة', 'price_per_night' => 50, 'capacity' => 1,
            'description' => 'سرير مفرد، واي فاي، تلفزيون.',
            'image_url' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800',
        ]);
        $double = RoomType::create([
            'name' => 'غرفة مزدوجة', 'price_per_night' => 80, 'capacity' => 2,
            'description' => 'سرير مزدوج، بلكون، إطلالة عالمدينة.',
            'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800',
        ]);
        $suite = RoomType::create([
            'name' => 'جناح عائلي', 'price_per_night' => 150, 'capacity' => 4,
            'description' => 'غرفتين نوم، صالون، جاكوزي، إطلالة بحرية.',
            'image_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800',
        ]);

        // ===== الغرف: 3 طوابق =====
        foreach ([1, 2, 3] as $floor) {
            Room::create(['number' => "{$floor}01", 'room_type_id' => $single->id, 'floor' => $floor]);
            Room::create(['number' => "{$floor}02", 'room_type_id' => $single->id, 'floor' => $floor]);
            Room::create(['number' => "{$floor}03", 'room_type_id' => $double->id, 'floor' => $floor]);
            Room::create(['number' => "{$floor}04", 'room_type_id' => $double->id, 'floor' => $floor]);
        }
        Room::create(['number' => '401', 'room_type_id' => $suite->id, 'floor' => 4]);
        Room::create(['number' => '402', 'room_type_id' => $suite->id, 'floor' => 4]);

        // ===== المنيو =====
        $menu = [
            ['name' => 'مقبلات', 'items' => [
                ['حمص بطحينة', 4, 'سمسم', 'https://images.unsplash.com/photo-1577805947697-89e18249d767?w=600'],
                ['متبل', 4, 'سمسم', null],
                ['تبولة', 5, null, 'https://images.unsplash.com/photo-1505253716362-afaea1d3d1af?w=600'],
            ]],
            ['name' => 'أطباق رئيسية', 'items' => [
                ['شيش طاووق', 12, null, 'https://images.unsplash.com/photo-1529006557810-274b9b2fc783?w=600'],
                ['كبة لبنية', 10, 'حليب,غلوتين', null],
                ['برغر لحم', 11, 'غلوتين,حليب', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600'],
                ['سلمون مشوي', 18, 'سمك', null],
            ]],
            ['name' => 'حلويات', 'items' => [
                ['كنافة', 6, 'حليب,غلوتين,مكسرات', null],
                ['بقلاوة بالفستق', 7, 'مكسرات,غلوتين', null],
            ]],
            ['name' => 'مشروبات', 'items' => [
                ['قهوة عربية', 2, null, null],
                ['عصير برتقال طبيعي', 3, null, null],
                ['ليموناضة بالنعنع', 3, null, null],
            ]],
        ];

        foreach ($menu as $i => $cat) {
            $category = MenuCategory::create(['name' => $cat['name'], 'sort' => $i]);
            foreach ($cat['items'] as [$name, $price, $allergens, $image]) {
                $category->items()->create([
                    'name' => $name, 'price' => $price, 'allergens' => $allergens, 'image_url' => $image,
                ]);
            }
        }

        // ===== حجز تجريبي: النزيل ساكن هلّق بالغرفة 103 =====
        $room = Room::where('number', '103')->first();
        $booking = Booking::create([
            'code' => 'SS-DEMO01', 'user_id' => $guest->id, 'room_id' => $room->id,
            'check_in' => now()->subDay()->toDateString(), 'check_out' => now()->addDays(2)->toDateString(),
            'guests' => 2, 'status' => 'checked_in', 'total_room' => 240,
        ]);
        $booking->folioItems()->create([
            'description' => 'إقامة 3 ليالي - غرفة 103 (غرفة مزدوجة)', 'amount' => 240, 'source' => 'room',
        ]);
        $room->update(['status' => 'occupied']);
    }
}
