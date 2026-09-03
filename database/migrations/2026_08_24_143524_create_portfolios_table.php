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
        Schema::create('portfolios', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vendor_id');
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('couple_name', 200)->nullable();
            $table->text('description')->nullable();
            $table->date('wedding_date')->nullable();
            $table->string('location', 255)->nullable();
            $table->integer('guest_count')->nullable();
            $table->string('wedding_style', 50)->nullable();
            $table->text('cover_url')->nullable();
            $table->bigInteger('budget_range_min')->nullable();
            $table->bigInteger('budget_range_max')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
