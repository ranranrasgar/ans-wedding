<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mengizinkan 1 invoice pembayaran kolektif di tingkat platform untuk beberapa booking vendor sekaligus,
 * sekaligus tetap mempertahankan tracking alokasi nominal per booking.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
            $table->uuid('booking_id')->nullable()->change();
            $table->foreignUuid('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->foreign('booking_id')->references('id')->on('bookings')->nullOnDelete();
            $table->index(['user_id', 'status']);
        });

        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignUuid('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->bigInteger('amount');
            $table->string('payment_type', 30);
            $table->timestamps();

            $table->unique(['payment_id', 'booking_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_allocations');

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['booking_id']);
            $table->dropColumn('user_id');
            $table->uuid('booking_id')->nullable(false)->change();
            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
        });
    }
};
