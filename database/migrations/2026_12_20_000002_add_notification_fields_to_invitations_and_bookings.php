<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Menambahkan kontrol notifikasi RSVP undangan dan penanda pengingat otomatis pada booking. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->boolean('notify_rsvp_via_gateway')->default(true)->after('is_published');
            $table->timestamp('last_rsvp_gateway_notified_at')->nullable()->after('notify_rsvp_via_gateway');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('unpaid_reminder_sent_at')->nullable()->after('completed_at');
            $table->timestamp('h7_reminder_sent_at')->nullable()->after('unpaid_reminder_sent_at');
            $table->timestamp('h1_reminder_sent_at')->nullable()->after('h7_reminder_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn(['notify_rsvp_via_gateway', 'last_rsvp_gateway_notified_at']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['unpaid_reminder_sent_at', 'h7_reminder_sent_at', 'h1_reminder_sent_at']);
        });
    }
};
