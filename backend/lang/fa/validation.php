<?php

// پیام‌های اعتبارسنجی به فارسی (برای قوانین به‌کاررفته در سامانه)
return [
    'accepted'        => ':attribute باید پذیرفته شود.',
    'after'           => ':attribute باید پس از :date باشد.',
    'after_or_equal'  => ':attribute باید :date یا پس از آن باشد.',
    'array'           => ':attribute باید یک فهرست باشد.',
    'before_or_equal' => ':attribute باید :date یا پیش از آن باشد.',
    'boolean'         => 'مقدار :attribute نادرست است.',
    'confirmed'       => 'تکرار :attribute مطابقت ندارد.',
    'date'            => ':attribute تاریخ معتبری نیست.',
    'date_format'     => 'قالب :attribute نادرست است.',
    'email'           => ':attribute باید یک ایمیل معتبر باشد.',
    'exists'          => ':attribute انتخاب‌شده وجود ندارد.',
    'in'              => 'مقدار :attribute معتبر نیست.',
    'integer'         => ':attribute باید عدد صحیح باشد.',
    'max'             => [
        'numeric' => ':attribute نباید بیشتر از :max باشد.',
        'string'  => ':attribute نباید بیشتر از :max نویسه باشد.',
        'array'   => ':attribute نباید بیش از :max مورد داشته باشد.',
    ],
    'min'             => [
        'numeric' => ':attribute باید دست‌کم :min باشد.',
        'string'  => ':attribute باید دست‌کم :min نویسه باشد.',
        'array'   => ':attribute باید دست‌کم :min مورد داشته باشد.',
    ],
    'numeric'         => ':attribute باید عدد باشد.',
    'regex'           => 'قالب :attribute نادرست است.',
    'required'        => 'وارد کردن :attribute الزامی است.',
    'required_if'     => 'وقتی :other برابر :value است، :attribute الزامی است.',
    'string'          => ':attribute باید متن باشد.',
    'unique'          => 'این :attribute قبلاً استفاده شده است.',
    'url'             => ':attribute باید یک نشانی معتبر باشد.',

    'attributes' => [
        'name' => 'نام', 'email' => 'ایمیل', 'phone' => 'شماره تلفن', 'password' => 'رمز عبور',
        'subject' => 'موضوع', 'message' => 'پیام', 'check_in' => 'تاریخ ورود', 'check_out' => 'تاریخ خروج',
        'guests' => 'تعداد مهمانان', 'room_type_id' => 'نوع اتاق', 'date' => 'تاریخ', 'time' => 'ساعت',
        'party_size' => 'تعداد نفرات', 'notes' => 'یادداشت', 'table_number' => 'شماره میز', 'type' => 'نوع سفارش',
        'allergies' => 'حساسیت‌ها', 'price' => 'قیمت', 'image_url' => 'نشانی تصویر', 'quantities' => 'تعدادها', 'items' => 'غذاهای سفارش', 'items.*.quantity' => 'تعداد',
        'menu_category_id' => 'دسته', 'status' => 'وضعیت', 'description' => 'توضیح',
    ],
    'values' => ['type' => ['table' => 'میز در رستوران', 'room_service' => 'سرویس اتاق']],
];
