<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tiga tabel ini sebelumnya hanya kerangka (id + timestamps) sehingga tidak
 * mungkin berisi data. Dibuat ulang sesuai docs/erd.md (bagian 16–18).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('booking_items');
        Schema::dropIfExists('booking_status_histories');
        Schema::dropIfExists('payments');

        Schema::create('booking_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('booking_id');
            $table->uuid('service_id')->nullable();
            $table->uuid('package_item_id')->nullable();
            $table->string('service_name', 200);
            $table->integer('quantity');
            $table->bigInteger('unit_price');
            $table->bigInteger('discount_amount')->default(0);
            $table->bigInteger('total_price');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('service_id')->references('id')->on('services')->nullOnDelete();
            $table->foreign('package_item_id')->references('id')->on('package_items')->nullOnDelete();
        });

        Schema::create('booking_status_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('booking_id');
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->uuid('changed_by')->nullable(); // null = sistem (mis. notifikasi Midtrans)
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('booking_id');
            $table->string('payment_number', 50)->unique();
            $table->bigInteger('amount');
            $table->string('payment_type', 30); // dp, installment, full_payment, refund
            $table->string('method', 50);
            $table->string('provider', 50)->nullable();
            $table->string('external_transaction_id', 255)->nullable();
            $table->string('status', 30); // pending, paid, failed, expired, cancelled
            $table->text('payment_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_items');
        Schema::dropIfExists('booking_status_histories');
        Schema::dropIfExists('payments');

        foreach (['booking_items', 'booking_status_histories', 'payments'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }
    }
};
