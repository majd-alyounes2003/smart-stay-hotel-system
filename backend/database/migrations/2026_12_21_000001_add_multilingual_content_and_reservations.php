<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Website redesign: translated content (AR / EN / FA), room amenities,
// featured dishes, translatable bill lines, table reservations and contact messages.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('description');
            $table->json('amenities')->nullable()->after('capacity');
        });

        Schema::table('menu_categories', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('name');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('description');
            $table->boolean('is_featured')->default(false)->after('is_available');
        });

        // Translation key + params of a bill line, so it can be shown in any language
        Schema::table('folio_items', function (Blueprint $table) {
            $table->json('meta')->nullable()->after('source');
        });

        Schema::create('table_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 30);
            $table->date('date');
            $table->string('time', 5);
            $table->unsignedTinyInteger('party_size');
            $table->string('notes', 500)->nullable();
            // pending = بانتظار التأكيد، confirmed = مؤكد، cancelled = ملغى
            $table->string('status')->default('pending');
            $table->string('locale', 5)->default('ar');
            $table->timestamps();

            $table->index(['date', 'status']);
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 30)->nullable();
            $table->string('subject', 150);
            $table->text('message');
            $table->string('locale', 5)->default('ar');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('table_reservations');
        Schema::table('folio_items', fn (Blueprint $t) => $t->dropColumn('meta'));
        Schema::table('menu_items', fn (Blueprint $t) => $t->dropColumn(['translations', 'is_featured']));
        Schema::table('menu_categories', fn (Blueprint $t) => $t->dropColumn('translations'));
        Schema::table('room_types', fn (Blueprint $t) => $t->dropColumn(['translations', 'amenities']));
    }
};
