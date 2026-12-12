<?php

namespace App\Console\Commands;

use App\Support\MediaStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Memindahkan seluruh media tersimpan di disk lokal (`storage/app/public`) ke Cloudflare R2
 * sekaligus memperbarui seluruh referensi URL di database menjadi URL publik R2.
 */
class MigrateMediaToR2 extends Command
{
    protected $signature = 'media:migrate-to-r2
        {--delete-local : Hapus file lokal di storage/app/public setelah terverifikasi ada di R2}
        {--dry-run : Tampilkan ringkasan rencana migrasi tanpa mengunggah atau mengubah data}';

    protected $description = 'Migrasi seluruh file media lokal (/storage/...) ke bucket Cloudflare R2 dan perbarui URL di database';

    /** @var array<string, list<string>> */
    private const TABLE_COLUMNS = [
        'users' => ['avatar_url'],
        'categories' => ['image_url'],
        'vendors' => ['logo_url', 'cover_url'],
        'service_media' => ['url', 'thumbnail_url'],
        'packages' => ['cover_url'],
        'portfolios' => ['cover_url'],
        'portfolio_media' => ['url', 'thumbnail_url'],
        'vendor_payouts' => ['proof_url'],
        'albums' => ['cover_url'],
        'album_media' => ['url'],
        'invitations' => ['bride_photo_url', 'groom_photo_url', 'cover_photo_url', 'soundtrack_url'],
    ];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $deleteLocal = (bool) $this->option('delete-local');

        $r2Config = config('filesystems.disks.r2', []);
        if (! $dryRun && (empty($r2Config['key']) || empty($r2Config['secret']) || empty($r2Config['bucket']) || empty($r2Config['endpoint']) || empty($r2Config['url']))) {
            $this->error('Konfigurasi R2 belum lengkap. Pastikan R2_ACCESS_KEY_ID, R2_SECRET_ACCESS_KEY, R2_BUCKET, R2_ENDPOINT, dan R2_URL sudah terisi.');

            return self::FAILURE;
        }

        $publicDisk = Storage::disk('public');
        $r2Disk = Storage::disk('r2');

        $files = array_values(array_filter(
            $publicDisk->allFiles(),
            fn (string $p) => basename($p) !== '.gitignore' && ! str_starts_with(basename($p), '.')
        ));

        $this->info(sprintf('Ditemukan %d file media lokal di storage/app/public.', count($files)));

        $uploadedPaths = [];
        foreach ($files as $relativePath) {
            $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
            $targetUrl = MediaStorage::urlForPath($relativePath, 'r2');

            if ($dryRun) {
                $this->line("[DRY-RUN] Upload: {$relativePath} -> {$targetUrl}");
                $uploadedPaths[$relativePath] = true;
                continue;
            }

            $mime = $this->detectMimeType($publicDisk->path($relativePath), $relativePath);
            $stream = $publicDisk->readStream($relativePath);
            if (! is_resource($stream)) {
                $this->warn("Gagal membuka stream file lokal: {$relativePath}");
                continue;
            }

            try {
                $r2Disk->put($relativePath, $stream, array_filter([
                    'visibility' => 'public',
                    'CacheControl' => 'public, max-age=31536000',
                    'ContentType' => $mime,
                ]));
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }

            $uploadedPaths[$relativePath] = true;
            $this->line("Uploaded ke R2: {$relativePath}");
        }

        $updatedRows = $this->rewriteDatabaseUrls($uploadedPaths, $dryRun);
        $this->info(sprintf('%s %d referensi URL media di database.', $dryRun ? '[DRY-RUN] Akan memperbarui' : 'Berhasil memperbarui', $updatedRows));

        if ($deleteLocal && ! $dryRun) {
            $deleted = 0;
            foreach (array_keys($uploadedPaths) as $relativePath) {
                if ($r2Disk->exists($relativePath)) {
                    $publicDisk->delete($relativePath);
                    $deleted++;
                }
            }
            $this->info("Menghapus {$deleted} file lokal yang sudah tersimpan aman di Cloudflare R2.");
        }

        return self::SUCCESS;
    }

    /**
     * @param  array<string, bool>  $uploadedPaths
     */
    private function rewriteDatabaseUrls(array $uploadedPaths, bool $dryRun): int
    {
        $updated = 0;
        $r2Disk = Storage::disk('r2');

        foreach (self::TABLE_COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                $rows = DB::table($table)
                    ->select(['id', $column])
                    ->whereNotNull($column)
                    ->where($column, '!=', '')
                    ->get();

                foreach ($rows as $row) {
                    $current = (string) $row->{$column};
                    $resolved = MediaStorage::resolveDiskAndPath($current);
                    if (! $resolved || $resolved[0] !== 'public') {
                        continue;
                    }

                    $relPath = $resolved[1];
                    $existsInR2 = isset($uploadedPaths[$relPath]) || (! $dryRun && $r2Disk->exists($relPath));
                    if (! $existsInR2) {
                        continue;
                    }

                    $newUrl = MediaStorage::urlForPath($relPath, 'r2');
                    if ($dryRun) {
                        $this->line("[DRY-RUN] DB {$table}.{$column} ({$row->id}): {$current} -> {$newUrl}");
                        $updated++;
                        continue;
                    }

                    DB::table($table)->where('id', $row->id)->update([$column => $newUrl]);
                    $updated++;
                }
            }
        }

        return $updated;
    }

    private function detectMimeType(string $localPath, string $relativePath): string
    {
        if (is_file($localPath)) {
            $detected = @mime_content_type($localPath);
            if ($detected && $detected !== 'application/octet-stream') {
                return $detected;
            }
        }

        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));

        return match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'mov' => 'video/quicktime',
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'm4a' => 'audio/mp4',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
