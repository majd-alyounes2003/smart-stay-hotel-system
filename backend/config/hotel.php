<?php

/*
|--------------------------------------------------------------------------
| Smart Stay — brand, contact and content settings
|--------------------------------------------------------------------------
| Everything a hotel owner is likely to change lives here (or in .env),
| so the public website never needs code edits for new contact details,
| opening hours, services or photography.
*/

return [

    'name' => env('HOTEL_NAME', 'Smart Stay'),

    // Supported interface languages. The first one is the default.
    'locales' => [
        'ar' => ['label' => 'العربية', 'short' => 'AR', 'dir' => 'rtl', 'hreflang' => 'ar'],
        'en' => ['label' => 'English', 'short' => 'EN', 'dir' => 'ltr', 'hreflang' => 'en'],
        'fa' => ['label' => 'فارسی', 'short' => 'FA', 'dir' => 'rtl', 'hreflang' => 'fa'],
    ],

    // Google Fonts families loaded per language (headings + body text).
    'fonts' => [
        'ar' => 'family=Amiri:wght@400;700&family=Tajawal:wght@300;400;500;700&family=Cormorant+Garamond:wght@600',
        'en' => 'family=Cormorant+Garamond:wght@500;600;700&family=Jost:wght@300;400;500;600',
        'fa' => 'family=Vazirmatn:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@600',
    ],

    // ===== Contact details (set the real values in .env) =====
    'address' => [
        'ar' => env('HOTEL_ADDRESS_AR', 'شارع الكورنيش، اللاذقية، سوريا'),
        'en' => env('HOTEL_ADDRESS_EN', 'Corniche Street, Latakia, Syria'),
        'fa' => env('HOTEL_ADDRESS_FA', 'خیابان کورنیش، لاذقیه، سوریه'),
    ],

    'contact' => [
        'phone'         => env('HOTEL_PHONE', '+963 41 000 0000'),
        'whatsapp'      => env('HOTEL_WHATSAPP'),
        'email'         => env('HOTEL_EMAIL', 'info@smartstay.test'),
        'reservations'  => env('HOTEL_RESERVATIONS_EMAIL', 'reservations@smartstay.test'),
        // Map pin used by the contact page (OpenStreetMap embed).
        'lat'           => (float) env('HOTEL_LAT', 35.5201),
        'lng'           => (float) env('HOTEL_LNG', 35.7768),
    ],

    // Social links: leave a value empty to hide its icon.
    'social' => array_filter([
        'instagram' => env('HOTEL_INSTAGRAM'),
        'facebook'  => env('HOTEL_FACEBOOK'),
        'x'         => env('HOTEL_X'),
        'tiktok'    => env('HOTEL_TIKTOK'),
        'whatsapp'  => env('HOTEL_WHATSAPP') ? 'https://wa.me/' . preg_replace('/\D/', '', (string) env('HOTEL_WHATSAPP')) : null,
    ]),

    // Restaurant opening hours, also used to validate table reservations.
    'restaurant' => [
        'opens'          => env('RESTAURANT_OPENS', '12:00'),
        'closes'         => env('RESTAURANT_CLOSES', '23:00'),
        'slot_minutes'   => 30,
        'max_party'      => 12,
        'max_days_ahead' => 90,
    ],

    'check_in_time'  => env('HOTEL_CHECK_IN', '14:00'),
    'check_out_time' => env('HOTEL_CHECK_OUT', '12:00'),

    /*
     | Services shown on the website. Only list what the hotel really offers.
     | Translations already exist for: breakfast, parking, pool, airport, laundry
     | — add their keys here (with an icon) once they are available.
     */
    'services' => [
        'wifi'         => 'bi-wifi',
        'room_service' => 'bi-bell',
        'restaurant'   => 'bi-cup-hot',
        'reception'    => 'bi-person-badge',
        'housekeeping' => 'bi-stars',
        'digital_key'  => 'bi-qr-code',
        'unified_bill' => 'bi-receipt',
        'allergy'      => 'bi-shield-check',
        'mobile_app'   => 'bi-phone',
    ],

    // Icons for room amenities stored on each room type.
    'amenity_icons' => [
        'wifi'        => 'bi-wifi',
        'tv'          => 'bi-tv',
        'single_bed'  => 'bi-moon-stars',
        'double_bed'  => 'bi-moon-stars',
        'balcony'     => 'bi-door-open',
        'city_view'   => 'bi-buildings',
        'sea_view'    => 'bi-water',
        'two_bedrooms' => 'bi-house-door',
        'living_room' => 'bi-lamp',
        'jacuzzi'     => 'bi-droplet',
        'room_service' => 'bi-bell',
        'digital_key' => 'bi-qr-code',
    ],

    /*
     | Photography (Unsplash photo ids). Images are requested at the exact
     | width needed, in modern formats, with responsive srcsets.
     */
    'images' => [
        'hero' => [
            '1566073771259-6a8506099945',
            '1542314831-068cd1dbfeeb',
            '1517248135467-4c7edcad34c4',
        ],
        'about'          => '1564501049412-61c2a3083791',
        'about_detail'   => '1590490360182-c33d57733427',
        'restaurant'     => '1414235077428-338989a2e8c0',
        'restaurant_alt' => '1555396273-367ea4eb4db5',
        'rooms'          => '1618773928121-c32242e63f39',
        'services'       => '1571896349842-33c89424de2d',
        'gallery_banner' => '1520250497591-112f2f40a3f4',
        'contact'        => '1551882547-ff40c63fe5fa',
        'booking'        => '1578683010236-d716f9a3f461',
        'auth'           => '1445019980597-93fa8acb246c',
    ],

    // Gallery: [photo id, category, caption key]
    'gallery' => [
        ['1566073771259-6a8506099945', 'hotel', 'gallery.cap.exterior'],
        ['1564501049412-61c2a3083791', 'hotel', 'gallery.cap.lobby'],
        ['1631049307264-da0ec9d70304', 'rooms', 'gallery.cap.single'],
        ['1611892440504-42a792e24d32', 'rooms', 'gallery.cap.double'],
        ['1582719478250-c89cae4dc85b', 'rooms', 'gallery.cap.suite'],
        ['1517248135467-4c7edcad34c4', 'restaurant', 'gallery.cap.dining_room'],
        ['1414235077428-338989a2e8c0', 'restaurant', 'gallery.cap.evening'],
        ['1529006557810-274b9b2fc783', 'food', 'gallery.cap.grill'],
        ['1577805947697-89e18249d767', 'food', 'gallery.cap.mezze'],
        ['1618773928121-c32242e63f39', 'rooms', 'gallery.cap.bedroom'],
        ['1505253716362-afaea1d3d1af', 'food', 'gallery.cap.salad'],
        ['1542314831-068cd1dbfeeb', 'hotel', 'gallery.cap.night'],
    ],
];
