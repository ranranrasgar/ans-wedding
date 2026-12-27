<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tabel promo sebelumnya hanya kerangka; dibangun ulang untuk kode kupon di checkout. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('promo_usages');
        Schema::dropIfExists('promos');

        Schema::create('promos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 40)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('discount_type', 10); // percent | fixed
            $table->bigInteger('discount_value');
            $table->bigInteger('max_discount')->nullable();
            $table->bigInteger('min_order')->default(0);
            $table->unsignedInteger('quota')->nullable();
            $table->unsignedInteger('per_user_limit')->default(1);
            $table->uuid('vendor_id')->nullable(); // null = semua vendor, ditanggung platform
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->nullOnDelete();
        });

        Schema::create('promo_usages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('promo_id');
            $table->uuid('user_id');
            $table->json('booking_ids');
            $table->bigInteger('discount_amount');
            $table->timestamps();

            $table->foreign('promo_id')->references('id')->on('promos')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->uuid('promo_id')->nullable()->after('discount_amount');
            $table->bigInteger('promo_subsidy')->default(0)->after('promo_id');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['promo_id', 'promo_subsidy']);
        });
        Schema::dropIfExists('promo_usages');
        Schema::dropIfExists('promos');
    }
};
