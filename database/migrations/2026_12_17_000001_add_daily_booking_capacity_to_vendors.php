<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kuota booking terkonfirmasi per tanggal untuk setiap vendor.
 * Tanggal dianggap penuh bila jumlah booking aktif pada tanggal itu sudah mencapai kuota.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->unsignedSmallInteger('daily_booking_capacity')->default(1)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('daily_booking_capacity');
        });
    }
};
