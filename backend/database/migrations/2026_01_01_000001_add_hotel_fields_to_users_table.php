<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// بيضيف لجدول المستخدمين: الدور (الصلاحية)، رقم الموبايل، والحساسيات الغذائية
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // الأدوار: admin (مدير)، receptionist (استقبال)، chef (مطبخ)، guest (نزيل)
            $table->string('role')->default('guest')->after('email');
            $table->string('phone')->nullable()->after('role');
            // الحساسيات مفصولة بفاصلة، مثلاً: "مكسرات,حليب"
            $table->string('allergies')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'allergies']);
        });
    }
};
