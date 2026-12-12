<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membangun ulang tabel stub albums/album_media dan menambahkan tabel undangan digital,
 * RSVP tamu, serta order aktivasi undangan berbayar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('album_media');
        Schema::dropIfExists('albums');

        Schema::create('albums', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('wedding_profile_id')->nullable();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('cover_url', 500)->nullable();
            $table->string('privacy', 30)->default('public'); // public, private
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('wedding_profile_id')->references('id')->on('wedding_profiles')->nullOnDelete();
        });

        Schema::create('album_media', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('album_id');
            $table->string('url', 500);
            $table->string('caption', 255)->nullable();
            $table->string('category', 50)->nullable(); // prewedding, akad, resepsi, keluarga
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('album_id')->references('id')->on('albums')->onDelete('cascade');
        });

        Schema::create('invitations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->unique();
            $table->uuid('wedding_profile_id')->nullable();
            $table->string('subdomain', 63)->unique();
            $table->string('template_key', 50)->default('classic-burgundy');
            $table->string('primary_feature', 30)->default('invitation'); // invitation | gallery
            $table->json('layout_sections');
            $table->json('theme_config')->nullable();
            $table->string('opening_title', 160)->default('The Wedding Of');
            $table->string('bride_name', 150)->nullable();
            $table->string('bride_nickname', 80)->nullable();
            $table->string('bride_parents', 255)->nullable();
            $table->string('bride_photo_url', 500)->nullable();
            $table->string('groom_name', 150)->nullable();
            $table->string('groom_nickname', 80)->nullable();
            $table->string('groom_parents', 255)->nullable();
            $table->string('groom_photo_url', 500)->nullable();
            $table->string('cover_photo_url', 500)->nullable();
            $table->boolean('use_personal_photos')->default(true);
            $table->text('quote_text')->nullable();
            $table->string('quote_source', 150)->nullable();
            $table->text('opening_message')->nullable();
            $table->date('event_date')->nullable();
            $table->string('akad_title', 100)->default('Akad Nikah');
            $table->string('akad_time', 100)->nullable();
            $table->string('akad_venue', 255)->nullable();
            $table->text('akad_address')->nullable();
            $table->string('resepsi_title', 100)->default('Resepsi Pernikahan');
            $table->string('resepsi_time', 100)->nullable();
            $table->string('resepsi_venue', 255)->nullable();
            $table->text('resepsi_address')->nullable();
            $table->string('maps_url', 500)->nullable();
            $table->text('love_story')->nullable();
            $table->string('gift_bank_name', 100)->nullable();
            $table->string('gift_account_number', 80)->nullable();
            $table->string('gift_account_holder', 150)->nullable();
            $table->text('gift_address')->nullable();
            $table->boolean('soundtrack_enabled')->default(false);
            $table->string('soundtrack_preset', 80)->nullable();
            $table->string('soundtrack_url', 500)->nullable();
            $table->string('soundtrack_title', 150)->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('admin_complimentary')->default(false);
            $table->unsignedInteger('view_count')->default(0);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('wedding_profile_id')->references('id')->on('wedding_profiles')->nullOnDelete();
        });

        Schema::create('invitation_rsvps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('invitation_id');
            $table->string('guest_name', 150);
            $table->string('attendance', 30)->default('hadir'); // hadir, tidak_hadir, ragu
            $table->unsignedInteger('guest_count')->default(1);
            $table->text('message')->nullable();
            $table->timestamps();

            $table->foreign('invitation_id')->references('id')->on('invitations')->onDelete('cascade');
        });

        Schema::create('invitation_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('invitation_id')->nullable();
            $table->string('order_number', 50)->unique();
            $table->bigInteger('amount');
            $table->string('status', 30)->default('pending'); // pending, paid, failed, expired, cancelled
            $table->string('method', 50)->default('midtrans');
            $table->string('external_transaction_id', 255)->nullable();
            $table->text('payment_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('invitation_id')->references('id')->on('invitations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_orders');
        Schema::dropIfExists('invitation_rsvps');
        Schema::dropIfExists('invitations');
        Schema::dropIfExists('album_media');
        Schema::dropIfExists('albums');

        foreach (['albums', 'album_media'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }
    }
};
