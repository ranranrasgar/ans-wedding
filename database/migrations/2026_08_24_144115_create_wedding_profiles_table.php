<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wedding_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('partner_name', 150)->nullable();
            $table->string('bride_name', 150)->nullable();
            $table->string('groom_name', 150)->nullable();
            $table->date('wedding_date')->nullable();
            $table->text('wedding_location')->nullable();
            $table->string('venue_name', 255)->nullable();
            $table->integer('guest_count')->nullable();
            $table->bigInteger('budget_min')->nullable();
            $table->bigInteger('budget_max')->nullable();
            $table->string('wedding_style', 50)->nullable();
            $table->string('wedding_type', 50)->nullable();
            $table->text('story')->nullable();
            $table->string('status', 30)->default('planning');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wedding_profiles');
    }
};
