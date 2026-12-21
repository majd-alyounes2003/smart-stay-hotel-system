<?php

// رسائل التحقق بالعربية (للقواعد المستخدمة في النظام)
return [
    'accepted'        => 'يجب قبول :attribute.',
    'after'           => 'يجب أن يكون :attribute بعد :date.',
    'after_or_equal'  => 'يجب أن يكون :attribute في :date أو بعده.',
    'array'           => 'يجب أن يكون :attribute قائمة.',
    'before_or_equal' => 'يجب أن يكون :attribute في :date أو قبله.',
    'boolean'         => 'قيمة :attribute غير صحيحة.',
    'confirmed'       => 'تأكيد :attribute غير مطابق.',
    'date'            => ':attribute ليس تاريخاً صحيحاً.',
    'date_format'     => 'صيغة :attribute غير صحيحة.',
    'email'           => 'يجب أن يكون :attribute بريداً إلكترونياً صحيحاً.',
    'exists'          => ':attribute المحدّد غير موجود.',
    'in'              => 'قيمة :attribute غير صالحة.',
    'integer'         => 'يجب أن يكون :attribute عدداً صحيحاً.',
    'max'             => [
        'numeric' => 'يجب ألّا يتجاوز :attribute القيمة :max.',
        'string'  => 'يجب ألّا يتجاوز :attribute :max حرفاً.',
        'array'   => 'يجب ألّا يحتوي :attribute على أكثر من :max عناصر.',
    ],
    'min'             => [
        'numeric' => 'يجب أن يكون :attribute على الأقل :min.',
        'string'  => 'يجب أن يتكوّن :attribute من :min أحرف على الأقل.',
        'array'   => 'يجب أن يحتوي :attribute على :min عناصر على الأقل.',
    ],
    'numeric'         => 'يجب أن يكون :attribute رقماً.',
    'regex'           => 'صيغة :attribute غير صحيحة.',
    'required'        => 'حقل :attribute مطلوب.',
    'required_if'     => 'حقل :attribute مطلوب عندما يكون :other :value.',
    'string'          => 'يجب أن يكون :attribute نصاً.',
    'unique'          => ':attribute مستخدم من قبل.',
    'url'             => 'يجب أن يكون :attribute رابطاً صحيحاً.',

    'attributes' => [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'phone' => 'رقم الهاتف', 'password' => 'كلمة المرور',
        'subject' => 'الموضوع', 'message' => 'الرسالة', 'check_in' => 'تاريخ الوصول', 'check_out' => 'تاريخ المغادرة',
        'guests' => 'عدد الضيوف', 'room_type_id' => 'نوع الغرفة', 'date' => 'التاريخ', 'time' => 'الوقت',
        'party_size' => 'عدد الأشخاص', 'notes' => 'الملاحظات', 'table_number' => 'رقم الطاولة', 'type' => 'نوع الطلب',
        'allergies' => 'الحساسية', 'price' => 'السعر', 'image_url' => 'رابط الصورة', 'quantities' => 'الكميات', 'items' => 'أطباق الطلب', 'items.*.quantity' => 'الكمية',
        'menu_category_id' => 'الصنف', 'status' => 'الحالة', 'description' => 'الوصف',
    ],
    'values' => ['type' => ['table' => 'طاولة في المطعم', 'room_service' => 'خدمة الغرف']],
];
