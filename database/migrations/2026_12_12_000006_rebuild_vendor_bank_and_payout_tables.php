<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel vendor_bank_accounts dan vendor_payouts sebelumnya hanya kerangka (id + timestamps).
 * Dibuat ulang untuk mendukung rekening bank vendor dan alur pencairan dana dari platform.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('vendor_payouts');
        Schema::dropIfExists('vendor_bank_accounts');

        Schema::create('vendor_bank_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vendor_id');
            $table->string('bank_name', 100);
            $table->string('account_number', 50);
            $table->string('account_holder_name', 150);
            $table->string('branch_name', 100)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->string('verification_status', 30)->default('verified');
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });

        Schema::create('vendor_payouts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('payout_number', 50)->unique();
            $table->uuid('vendor_id');
            $table->uuid('bank_account_id')->nullable();
            $table->bigInteger('amount');
            $table->decimal('commission_rate', 5, 2)->default(10);
            $table->json('bank_snapshot')->nullable();
            $table->string('status', 30)->default('pending'); // pending, approved, paid, rejected
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('transfer_reference', 120)->nullable();
            $table->string('proof_url', 500)->nullable();
            $table->uuid('requested_by')->nullable();
            $table->uuid('processed_by')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->foreign('bank_account_id')->references('id')->on('vendor_bank_accounts')->nullOnDelete();
            $table->foreign('requested_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('processed_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_payouts');
        Schema::dropIfExists('vendor_bank_accounts');

        foreach (['vendor_bank_accounts', 'vendor_payouts'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }
    }
};
