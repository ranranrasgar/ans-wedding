<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Kolom cache rating vendor/paket sempat diisi angka contoh oleh seeder.
 * Samakan dengan ulasan yang benar-benar terbit; setelah ini Review::refreshAggregates yang menjaganya.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['vendors' => 'vendor_id', 'packages' => 'package_id'] as $table => $column) {
            DB::table($table)->update(['average_rating' => 0, 'total_reviews' => 0]);

            DB::table('reviews')->where('status', 'published')->whereNotNull($column)
                ->selectRaw("{$column} as target_id, avg(rating) as avg_rating, count(*) as total")
                ->groupBy($column)->get()
                ->each(fn ($row) => DB::table($table)->where('id', $row->target_id)->update([
                    'average_rating' => round((float) $row->avg_rating, 2),
                    'total_reviews' => $row->total,
                ]));
        }
    }

    public function down(): void
    {
        // Data contoh lama tidak dipulihkan.
    }
};
