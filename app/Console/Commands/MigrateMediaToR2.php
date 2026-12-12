<?php

namespace App\Console\Commands;

use App\Support\MediaStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Memindahkan seluruh media tersimpan di disk lokal (`storage/app/public`) serta
 * gambar seed / URL eksternal (--include-remote) ke Cloudflare R2, lalu memperbarui database.
 */
class MigrateMediaToR2 extends Command
{
    protected $signature = 'media:migrate-to-r2
        {--delete-local : Hapus file lokal di storage/app/public setelah terverifikasi ada di R2}
        {--include-remote : Unduh & pindahkan gambar URL eksternal (mis. data seed Unsplash) ke R2}
        {--dry-run : Tampilkan ringkasan rencana migrasi tanpa mengunggah atau mengubah data}';

    protected $description = 'Migrasi file media lokal (/storage/...) dan media eksternal seed ke bucket Cloudflare R2';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $deleteLocal = (bool) $this->option('delete-local');
        $includeRemote = (bool) $this->option('include-remote');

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

        $updatedRows = $this->rewriteLocalDatabaseUrls($uploadedPaths, $dryRun);
        $this->info(sprintf('%s %d referensi URL lokal di database.', $dryRun ? '[DRY-RUN] Akan memperbarui' : 'Berhasil memperbarui', $updatedRows));

        if ($includeRemote) {
            $remoteUpdated = $this->syncRemoteDatabaseUrls($dryRun);
            $this->info(sprintf('%s %d referensi URL eksternal/seed ke R2.', $dryRun ? '[DRY-RUN] Akan menyinkronkan' : 'Berhasil menyinkronkan', $remoteUpdated));
        }

        if ($deleteLocal && ! $dryRun && count($uploadedPaths) > 0) {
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
    private function rewriteLocalDatabaseUrls(array $uploadedPaths, bool $dryRun): int
    {
        $updated = 0;
        $r2Disk = Storage::disk('r2');

        foreach (MediaStorage::MEDIA_TABLE_COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                $pk = $table === 'settings' ? 'key' : 'id';
                if (! Schema::hasColumn($table, $pk)) {
                    continue;
                }

                $rows = DB::table($table)
                    ->select([$pk, $column])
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
                        $this->line("[DRY-RUN] DB {$table}.{$column} ({$row->{$pk}}): {$current} -> {$newUrl}");
                        $updated++;
                        continue;
                    }

                    DB::table($table)->where($pk, $row->{$pk})->update([$column => $newUrl]);
                    $updated++;
                }
            }
        }

        return $updated;
    }

    private function syncRemoteDatabaseUrls(bool $dryRun): int
    {
        $r2BasePrefix = rtrim((string) config('filesystems.disks.r2.url', ''), '/') . '/';
        $remoteUrls = [];
        $locations = [];

        foreach (MediaStorage::MEDIA_TABLE_COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                $pk = $table === 'settings' ? 'key' : 'id';
                if (! Schema::hasColumn($table, $pk)) {
                    continue;
                }

                $rows = DB::table($table)
                    ->select([$pk, $column])
                    ->whereNotNull($column)
                    ->where(function ($q) use ($column) {
                        $q->where($column, 'like', 'http://%')
                            ->orWhere($column, 'like', 'https://%');
                    })
                    ->get();

                foreach ($rows as $row) {
                    $url = trim((string) $row->{$column});
                    if ($url === '' || ($r2BasePrefix !== '/' && str_starts_with($url, $r2BasePrefix))) {
                        continue;
                    }
                    if (MediaStorage::resolveDiskAndPath($url) !== null) {
                        continue;
                    }
                    // Lewati audio custom eksternal bila bukan file gambar.
                    if ($table === 'invitations' && $column === 'soundtrack_url') {
                        continue;
                    }

                    $remoteUrls[$url] = true;
                    $locations[$table][$column][$url][] = $row->{$pk};
                }
            }
        }

        $this->info(sprintf('Ditemukan %d URL gambar eksternal unik (%d referensi).', count($remoteUrls), collect($locations)->flatten(3)->count()));

        $mapped = [];
        foreach (array_keys($remoteUrls) as $remoteUrl) {
            if ($dryRun) {
                $previewUrl = MediaStorage::urlForPath('seeded/' . sha1($remoteUrl) . '.jpg', 'r2');
                $this->line("[DRY-RUN] Seeded Remote: {$remoteUrl} -> {$previewUrl}");
                $mapped[$remoteUrl] = $previewUrl;
                continue;
            }

            $synced = MediaStorage::syncExternalImage($remoteUrl, 'seeded', 'r2');
            if ($synced) {
                $mapped[$remoteUrl] = $synced;
                $this->line("Synced ke R2: {$remoteUrl} -> {$synced}");
            } else {
                $this->warn("Gagal mengunduh/sync gambar eksternal: {$remoteUrl}");
            }
        }

        $updated = 0;
        foreach ($locations as $table => $cols) {
            foreach ($cols as $column => $urlMap) {
                foreach ($urlMap as $remoteUrl => $ids) {
                    if (! isset($mapped[$remoteUrl])) {
                        continue;
                    }
                    $updated += count($ids);
                    if (! $dryRun) {
                        DB::table($table)->where($column, $remoteUrl)->update([$column => $mapped[$remoteUrl]]);
                    }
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
