<?php

namespace App\Console\Commands;

use App\Support\AnsBrochureCatalog;
use Illuminate\Console\Command;

class ImportAnsBrochures extends Command
{
    protected $signature = 'ans:import-brochures
        {--vendor= : ID, slug, atau nama vendor target (bawaan: ANS)}
        {--keep-dummy : Pertahankan item dummy seeder lama pada vendor ANS}';

    protected $description = 'Impor paket pernikahan dan price list layanan satuan resmi dari brosur ANS lengkap dengan thumbnail media';

    public function handle(): int
    {
        $vendor = AnsBrochureCatalog::resolveTargetVendor($this->option('vendor'));
        $keepDummy = (bool) $this->option('keep-dummy');

        $result = AnsBrochureCatalog::syncVendorCatalog(
            vendor: $vendor,
            cleanupDummy: ! $keepDummy,
            uploadMedia: true,
        );

        $this->info('Katalog brosur ANS berhasil disinkronkan.');
        $this->table(
            ['Metrik', 'Nilai'],
            [
                ['Vendor', $result['vendor']],
                ['Layanan Price List Aktif', (string) $result['active_services']],
                ['Komponen Rincian Paket', (string) $result['component_services']],
                ['Paket Pernikahan Aktif', (string) $result['packages']],
                ['Aset Thumbnail Terunggah', (string) $result['uploaded_assets']],
                ['Dummy Dihapus (Layanan/Paket)', ($result['cleanup']['deleted_services'] ?? 0) . ' / ' . ($result['cleanup']['deleted_packages'] ?? 0)],
                ['Dummy Review Dibersihkan', (string) ($result['cleanup']['deleted_dummy_reviews'] ?? 0)],
            ]
        );

        return self::SUCCESS;
    }
}
