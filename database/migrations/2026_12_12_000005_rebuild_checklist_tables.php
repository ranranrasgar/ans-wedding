<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Tabel checklist sebelumnya hanya kerangka (id + timestamps); dibangun ulang sesuai docs/erd.md. */
return new class extends Migration
{
    /** Template bawaan Ans Wedding (docs/prd.md §16). [judul, fase, hari sebelum pernikahan] */
    private const TEMPLATES = [
        ['Tentukan tanggal pernikahan', '12_bulan', 365],
        ['Tentukan anggaran', '12_bulan', 360],
        ['Booking venue', '12_bulan', 330],
        ['Booking wedding organizer', '12_bulan', 300],
        ['Pilih dekorasi', '9_bulan', 270],
        ['Pilih catering', '9_bulan', 260],
        ['Pilih makeup artist', '9_bulan', 250],
        ['Pilih busana pengantin', '9_bulan', 240],
        ['Sesi pre-wedding', '6_bulan', 180],
        ['Pesan undangan', '6_bulan', 170],
        ['Pesan souvenir', '6_bulan', 160],
        ['Finalisasi daftar tamu', '1_bulan', 30],
        ['Technical meeting dengan vendor', '1_bulan', 21],
        ['Fitting busana terakhir', '1_bulan', 14],
        ['Pelunasan pembayaran vendor', '1_bulan', 7],
    ];

    public function up(): void
    {
        Schema::dropIfExists('wedding_tasks');
        Schema::dropIfExists('checklist_templates');

        Schema::create('checklist_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('wedding_phase', 50);
            $table->integer('days_before_wedding')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_default')->default(true);
            $table->timestamps();
        });

        Schema::create('wedding_tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('wedding_profile_id');
            $table->uuid('template_id')->nullable();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->date('due_date')->nullable();
            $table->string('priority', 20)->nullable();
            $table->string('status', 20)->default('todo');
            $table->timestamp('completed_at')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('wedding_profile_id')->references('id')->on('wedding_profiles')->cascadeOnDelete();
            $table->foreign('template_id')->references('id')->on('checklist_templates')->nullOnDelete();
        });

        $now = now();
        DB::table('checklist_templates')->insert(array_map(fn ($row, $i) => [
            'id' => (string) Str::uuid(),
            'title' => $row[0],
            'wedding_phase' => $row[1],
            'days_before_wedding' => $row[2],
            'sort_order' => $i,
            'is_default' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ], self::TEMPLATES, array_keys(self::TEMPLATES)));
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_tasks');
        Schema::dropIfExists('checklist_templates');

        foreach (['checklist_templates', 'wedding_tasks'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }
    }
};
