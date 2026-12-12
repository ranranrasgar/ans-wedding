<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ChecklistTemplate extends Model
{
    use HasUuids;

    /** Label fase untuk pengelompokan di halaman checklist, urut dari yang paling awal. */
    public const PHASES = [
        '12_bulan' => '12 Bulan Sebelum',
        '9_bulan' => '9 Bulan Sebelum',
        '6_bulan' => '6 Bulan Sebelum',
        '3_bulan' => '3 Bulan Sebelum',
        '1_bulan' => '1 Bulan Sebelum',
    ];

    protected $guarded = [];

    protected $casts = ['is_default' => 'boolean'];
}
