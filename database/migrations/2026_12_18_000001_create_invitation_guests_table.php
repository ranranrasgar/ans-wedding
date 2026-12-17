<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tamu undangan: kode QR unik per nama tamu, dicatat saat discan di lokasi acara.
        Schema::create('invitation_guests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('invitation_id');
            $table->string('name', 150);
            $table->string('code', 20)->unique();
            $table->timestamp('checked_in_at')->nullable();
            $table->unsignedInteger('scan_count')->default(0);
            $table->timestamps();

            $table->unique(['invitation_id', 'name']);
            $table->foreign('invitation_id')->references('id')->on('invitations')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_guests');
    }
};
