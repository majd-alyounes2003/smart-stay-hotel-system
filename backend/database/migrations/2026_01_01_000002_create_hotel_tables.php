<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// جداول الفندق: أنواع الغرف، الغرف، الحجوزات، والفاتورة الموحّدة (Folio)
return new class extends Migration
{
    public function up(): void
    {
        // نوع الغرفة: مفردة، مزدوجة، جناح...
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price_per_night', 10, 2);
            $table->unsignedInteger('capacity');           // أقصى عدد أشخاص
            $table->string('image_url')->nullable();
            $table->timestamps();
        });

        // الغرف الحقيقية
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();             // رقم الغرفة مثل 101
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('floor');
            // available = جاهزة، occupied = مشغولة، dirty = بدها تنظيف، maintenance = صيانة
            $table->string('status')->default('available');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();               // رمز الحجز، بيظهر كـ QR (المفتاح الرقمي)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('guests');
            // confirmed = مؤكد، checked_in = وصل، checked_out = غادر، cancelled = ملغى
            $table->string('status')->default('confirmed');
            $table->decimal('total_room', 10, 2);           // تكلفة الإقامة فقط
            $table->boolean('paid')->default(false);
            $table->timestamps();

            $table->index(['room_id', 'check_in', 'check_out']);
        });

        // بنود الفاتورة الموحّدة: الإقامة + الأكل + الخدمات
        Schema::create('folio_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->string('source');                       // room أو restaurant أو service
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folio_items');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('room_types');
    }
};
