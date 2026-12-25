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

        // ===== أنواع الغرف (عربي + ترجمة إنكليزي وفارسي) =====
        $single = RoomType::create([
            'name' => 'غرفة مفردة', 'price_per_night' => 50, 'capacity' => 1,
            'description' => 'غرفة هادئة بسرير مفرد، مثالية لرحلات العمل والإقامات القصيرة.',
            'translations' => [
                'en' => ['name' => 'Single Room', 'description' => 'A quiet room with a single bed, ideal for business trips and short stays.'],
                'fa' => ['name' => 'اتاق یک‌نفره', 'description' => 'اتاقی آرام با تخت یک‌نفره، مناسب سفرهای کاری و اقامت‌های کوتاه.'],
            ],
            'amenities' => ['single_bed', 'wifi', 'tv', 'room_service', 'digital_key'],
            'image_url' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800',
        ]);
        $double = RoomType::create([
            'name' => 'غرفة مزدوجة', 'price_per_night' => 80, 'capacity' => 2,
            'description' => 'سرير مزدوج وشرفة خاصة تطل على المدينة، لإقامة مريحة لشخصين.',
            'translations' => [
                'en' => ['name' => 'Double Room', 'description' => 'A double bed and a private balcony overlooking the city, for a comfortable stay for two.'],
                'fa' => ['name' => 'اتاق دونفره', 'description' => 'تخت دونفره و بالکن اختصاصی رو به شهر، برای اقامتی راحت برای دو نفر.'],
            ],
            'amenities' => ['double_bed', 'balcony', 'city_view', 'wifi', 'tv', 'room_service', 'digital_key'],
            'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800',
        ]);
        $suite = RoomType::create([
            'name' => 'جناح عائلي', 'price_per_night' => 150, 'capacity' => 4,
            'description' => 'غرفتا نوم وصالة جلوس وجاكوزي مع إطلالة بحرية، مساحة واسعة للعائلة.',
            'translations' => [
                'en' => ['name' => 'Family Suite', 'description' => 'Two bedrooms, a living room and a jacuzzi with a sea view — generous space for the whole family.'],
                'fa' => ['name' => 'سوئیت خانوادگی', 'description' => 'دو اتاق خواب، نشیمن و جکوزی با منظره دریا — فضایی دلباز برای همه خانواده.'],
            ],
            'amenities' => ['two_bedrooms', 'living_room', 'jacuzzi', 'sea_view', 'wifi', 'tv', 'room_service', 'digital_key'],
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
        // [اسم عربي, سعر, حساسية, صورة, مميّز, وصف عربي, [en name, en desc], [fa name, fa desc]]
        $menu = [
            ['name' => ['مقبلات', 'Mezze & Starters', 'پیش‌غذاها'], 'items' => [
                ['حمص بطحينة', 4, 'سمسم', 'https://images.unsplash.com/photo-1577805947697-89e18249d767?w=600', true,
                    'حمص ناعم بالطحينة وزيت الزيتون البكر.', ['Hummus with Tahini', 'Silky chickpea purée with tahini and extra-virgin olive oil.'], ['حمص با ارده', 'پوره لطیف نخود با ارده و روغن زیتون فرابکر.']],
                ['متبل', 4, 'سمسم', null, false,
                    'باذنجان مشوي على الفحم مع الطحينة والليمون.', ['Moutabal', 'Charcoal-roasted aubergine with tahini and lemon.'], ['متبل', 'بادمجان کبابی روی ذغال با ارده و لیمو.']],
                ['تبولة', 5, null, 'https://images.unsplash.com/photo-1505253716362-afaea1d3d1af?w=600', false,
                    'بقدونس طازج وبرغل وبندورة مع دبس الرمان.', ['Tabbouleh', 'Fresh parsley, bulgur and tomato with pomegranate molasses.'], ['تبوله', 'جعفری تازه، بلغور و گوجه با رب انار.']],
            ]],
            ['name' => ['أطباق رئيسية', 'Main Courses', 'غذاهای اصلی'], 'items' => [
                ['شيش طاووق', 12, null, 'https://images.unsplash.com/photo-1529006557810-274b9b2fc783?w=600', true,
                    'قطع دجاج متبّلة ومشوية على الفحم مع الثوم.', ['Shish Tawook', 'Marinated chicken skewers grilled over charcoal, with garlic sauce.'], ['شیش طاووق', 'سیخ مرغ مزه‌دار کبابی روی ذغال با سس سیر.']],
                ['كبة لبنية', 10, 'حليب,غلوتين', null, false,
                    'كبة مطبوخة باللبن الساخن على الطريقة الشامية.', ['Kibbeh Labanieh', 'Kibbeh simmered in warm yoghurt, Damascene style.'], ['کبه لبنیه', 'کبه پخته در ماست گرم به سبک دمشقی.']],
                ['برغر لحم', 11, 'غلوتين,حليب', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600', true,
                    'لحم بقري طازج مع جبنة شيدر وخبز محمّص.', ['Beef Burger', 'Fresh beef with cheddar on a toasted bun.'], ['برگر گوشت', 'گوشت گاو تازه با پنیر چدار در نان برشته.']],
                ['سلمون مشوي', 18, 'سمك', null, false,
                    'فيليه سلمون مشوي مع خضار الموسم.', ['Grilled Salmon', 'Grilled salmon fillet with seasonal vegetables.'], ['سالمون کبابی', 'فیله سالمون کبابی با سبزیجات فصل.']],
            ]],
            ['name' => ['حلويات', 'Desserts', 'دسرها'], 'items' => [
                ['كنافة', 6, 'حليب,غلوتين,مكسرات', null, false,
                    'كنافة ناعمة بالجبنة والقطر والفستق الحلبي.', ['Knafeh', 'Soft cheese knafeh with syrup and pistachios.'], ['کنافه', 'کنافه نرم پنیری با شربت و پسته.']],
                ['بقلاوة بالفستق', 7, 'مكسرات,غلوتين', null, false,
                    'طبقات رقيقة من العجين المحشو بالفستق الحلبي.', ['Pistachio Baklava', 'Delicate layers of pastry filled with pistachios.'], ['باقلوا پسته‌ای', 'لایه‌های نازک خمیر با مغز پسته.']],
            ]],
            ['name' => ['مشروبات', 'Drinks', 'نوشیدنی‌ها'], 'items' => [
                ['قهوة عربية', 2, null, null, false,
                    'قهوة عربية بالهيل تُقدَّم ساخنة.', ['Arabic Coffee', 'Cardamom-scented Arabic coffee, served hot.'], ['قهوه عربی', 'قهوه عربی با عطر هل، داغ سرو می‌شود.']],
                ['عصير برتقال طبيعي', 3, null, null, false,
                    'برتقال طازج يُعصر عند الطلب.', ['Fresh Orange Juice', 'Freshly squeezed to order.'], ['آب‌پرتقال طبیعی', 'پرتقال تازه که هنگام سفارش گرفته می‌شود.']],
                ['ليموناضة بالنعنع', 3, null, null, false,
                    'ليمون ونعنع طازج مع الثلج.', ['Mint Lemonade', 'Fresh lemon and mint over ice.'], ['لیموناد نعنا', 'لیمو و نعنای تازه با یخ.']],
            ]],
        ];

        foreach ($menu as $i => $cat) {
            $category = MenuCategory::create([
                'name' => $cat['name'][0], 'sort' => $i,
                'translations' => ['en' => ['name' => $cat['name'][1]], 'fa' => ['name' => $cat['name'][2]]],
            ]);
            foreach ($cat['items'] as [$name, $price, $allergens, $image, $featured, $desc, $en, $fa]) {
                $category->items()->create([
                    'name' => $name, 'description' => $desc, 'price' => $price, 'allergens' => $allergens,
                    'image_url' => $image, 'is_featured' => $featured,
                    'translations' => [
                        'en' => ['name' => $en[0], 'description' => $en[1]],
                        'fa' => ['name' => $fa[0], 'description' => $fa[1]],
                    ],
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
        $params = ['nights' => 3, 'room' => '103', 'type' => $double->trMap('name')];
        $booking->folioItems()->create([
            'description' => __('folio.stay', i18n_params($params, 'ar'), 'ar'), 'amount' => 240, 'source' => 'room',
            'meta' => ['key' => 'folio.stay', 'params' => $params],
        ]);
        $room->update(['status' => 'occupied']);
    }
}
