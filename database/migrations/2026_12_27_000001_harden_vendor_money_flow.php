<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pengamanan alur uang vendor:
 * - komisi platform dikunci per booking saat pembayaran pertama masuk,
 * - pencatatan refund ke customer,
 * - rekening bank vendor perlu diverifikasi admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 2)->nullable()->after('paid_amount');
            $table->bigInteger('refunded_amount')->default(0)->after('commission_rate');
        });

        // Booking lama yang sudah dibayar dikunci dengan persen komisi yang berlaku sekarang.
        $rate = (float) (DB::table('settings')->where('key', 'platform_commission_percent')->value('value') ?? 10);
        DB::table('bookings')->where('paid_amount', '>', 0)->whereNull('commission_rate')
            ->update(['commission_rate' => max(0, min(50, $rate))]);

        Schema::create('booking_refunds', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('booking_id');
            $table->bigInteger('amount');
            $table->text('reason');
            $table->string('transfer_reference', 120)->nullable();
            $table->string('proof_url', 500)->nullable();
            $table->uuid('processed_by')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
            $table->foreign('processed_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('vendor_bank_accounts', function (Blueprint $table) {
            $table->text('verification_note')->nullable()->after('verification_status');
            $table->uuid('verified_by')->nullable()->after('verification_note');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('vendor_bank_accounts', function (Blueprint $table) {
            $table->dropColumn(['verification_note', 'verified_by', 'verified_at']);
        });
        Schema::dropIfExists('booking_refunds');
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['commission_rate', 'refunded_amount']);
        });
    }
};
