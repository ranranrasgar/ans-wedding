<?php

namespace App\Support;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Manajemen terpusat penyimpanan media (gambar, video, audio, dokumen)
 * ke disk terkonfigurasi (`public` lokal atau `r2` Cloudflare R2),
 * termasuk pengecekan referensi database agar penghapusan file lama tidak menjadi sampah maupun mematahkan data lain.
 */
class MediaStorage
{
    /** @var array<string, list<string>> */
    public const MEDIA_TABLE_COLUMNS = [
        'users' => ['avatar_url'],
        'categories' => ['image_url'],
        'vendors' => ['logo_url', 'cover_url'],
        'service_media' => ['url', 'thumbnail_url'],
        'packages' => ['cover_url'],
        'portfolios' => ['cover_url'],
        'portfolio_media' => ['url', 'thumbnail_url'],
        'review_media' => ['url'],
        'vendor_payouts' => ['proof_url'],
        'albums' => ['cover_url'],
        'album_media' => ['url'],
        'invitations' => ['bride_photo_url', 'groom_photo_url', 'cover_photo_url', 'soundtrack_url'],
        'settings' => ['value'],
    ];

    /** @var list<string> */
    private const SOFT_DELETE_TABLES = ['users', 'vendors'];

    public static function diskName(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    public static function urlForPath(string $path, ?string $disk = null): string
    {
        $disk ??= self::diskName();
        $path = ltrim($path, '/');

        if ($disk === 'public') {
            return '/storage/' . $path;
        }

        $configuredUrl = config("filesystems.disks.{$disk}.url");
        if (filled($configuredUrl)) {
            return rtrim((string) $configuredUrl, '/') . '/' . $path;
        }

        /** @var FilesystemAdapter $storage */
        $storage = Storage::disk($disk);

        return rtrim((string) $storage->url($path), '/');
    }

    /**
     * Memetakan URL tersimpan (/storage/... atau https://answedding.com/media/... atau https://pub-...r2.dev/...) ke [disk, relativePath].
     *
     * @return array{0: string, 1: string}|null
     */
    public static function resolveDiskAndPath(?string $url): ?array
    {
        if (! filled($url)) {
            return null;
        }

        $url = trim((string) $url);

        if (str_starts_with($url, '/storage/')) {
            return ['public', ltrim(substr($url, strlen('/storage/')), '/')];
        }

        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl !== '' && str_starts_with($url, $appUrl . '/storage/')) {
            return ['public', ltrim(substr($url, strlen($appUrl . '/storage/')), '/')];
        }

        foreach (['r2', 's3'] as $remoteDisk) {
            $baseUrl = config("filesystems.disks.{$remoteDisk}.url");
            if (filled($baseUrl)) {
                $prefix = rtrim((string) $baseUrl, '/') . '/';
                if (str_starts_with($url, $prefix)) {
                    return [$remoteDisk, ltrim(substr($url, strlen($prefix)), '/')];
                }
            }
        }

        return null;
    }

    public static function isUrlInUse(string $url): bool
    {
        foreach (self::MEDIA_TABLE_COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existingCols = array_values(array_filter($columns, fn (string $c) => Schema::hasColumn($table, $c)));
            if ($existingCols === []) {
                continue;
            }

            $query = DB::table($table);
            if (in_array($table, self::SOFT_DELETE_TABLES, true) && Schema::hasColumn($table, 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            $query->where(function ($q) use ($existingCols, $url) {
                foreach ($existingCols as $idx => $col) {
                    if ($idx === 0) {
                        $q->where($col, $url);
                    } else {
                        $q->orWhere($col, $url);
                    }
                }
            });

            if ($query->exists()) {
                return true;
            }
        }

        return false;
    }

    /** Menghapus file di storage lokal / R2 bila sudah tidak direferensikan baris DB mana pun. */
    public static function deleteByUrl(?string $url): void
    {
        $resolved = self::resolveDiskAndPath($url);
        if (! $resolved) {
            return;
        }

        if ($url !== null && self::isUrlInUse($url)) {
            return;
        }

        [$disk, $path] = $resolved;
        try {
            Storage::disk($disk)->delete($path);
        } catch (\Throwable) {
            // Abaikan bila file lama sudah tidak ada atau gagal dihapus sementara.
        }
    }

    public static function putContents(string $path, string $contents, ?string $mimeType = null, ?string $targetDisk = null): string
    {
        $disk = $targetDisk ?? self::diskName();
        $path = ltrim($path, '/');

        $options = $disk === 'public'
            ? ['visibility' => 'public']
            : array_filter([
                'visibility' => 'public',
                'CacheControl' => 'public, max-age=31536000',
                'ContentType' => $mimeType,
            ]);

        Storage::disk($disk)->put($path, $contents, $options);

        return self::urlForPath($path, $disk);
    }

    public static function storeUploadedFile(UploadedFile $file, string $directory): string
    {
        $disk = self::diskName();
        $directory = trim($directory, '/');
        $rawExt = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin'));
        $ext = match ($rawExt) {
            'jpeg' => 'jpg',
            'mpga' => 'mp3',
            'qt' => 'mov',
            default => preg_replace('/[^a-z0-9]/', '', $rawExt) ?: 'bin',
        };

        $filename = Str::random(40) . '.' . $ext;
        $path = $directory . '/' . $filename;
        $mime = $file->getMimeType() ?: null;

        $options = $disk === 'public'
            ? ['visibility' => 'public']
            : array_filter([
                'visibility' => 'public',
                'CacheControl' => 'public, max-age=31536000',
                'ContentType' => $mime,
            ]);

        Storage::disk($disk)->putFileAs($directory, $file, $filename, $options);

        return self::urlForPath($path, $disk);
    }

    public static function replaceFile(UploadedFile $file, string $directory, ?string $currentUrl = null): string
    {
        $newUrl = self::storeUploadedFile($file, $directory);

        if ($currentUrl && $currentUrl !== $newUrl) {
            self::deleteByUrl($currentUrl);
        }

        return $newUrl;
    }

    /**
     * Mengunduh gambar eksternal (seperti data seed Unsplash), mengoptimalkan resolusinya,
     * lalu menyimpannya ke disk target (default R2) agar tidak bergantung URL pihak ketiga.
     */
    public static function syncExternalImage(string $remoteUrl, string $directory = 'seeded', ?string $targetDisk = null): ?string
    {
        $targetDisk ??= self::diskName();
        $directory = trim($directory, '/');
        $hash = sha1($remoteUrl);
        $diskStorage = Storage::disk($targetDisk);

        foreach (['jpg', 'png', 'webp'] as $existingExt) {
            $candidate = "{$directory}/{$hash}.{$existingExt}";
            if ($diskStorage->exists($candidate)) {
                return self::urlForPath($candidate, $targetDisk);
            }
        }

        try {
            $response = Http::timeout(20)->withHeaders([
                'User-Agent' => 'AnsWeddingMediaSync/1.0',
            ])->get($remoteUrl);

            if (! $response->successful()) {
                return null;
            }

            $raw = $response->body();
            if ($raw === '') {
                return null;
            }

            $headerMime = strtolower(strtok((string) $response->header('Content-Type'), ';') ?: '');
            $optimized = ImageUploader::optimizeBytes($raw, $headerMime, 1400, 88, null, true);

            if ($optimized) {
                $path = "{$directory}/{$hash}." . $optimized['ext'];

                return self::putContents($path, $optimized['bytes'], $optimized['mime'], $targetDisk);
            }

            if (str_starts_with($headerMime, 'image/')) {
                $ext = match ($headerMime) {
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    'image/gif' => 'gif',
                    default => 'jpg',
                };
                $path = "{$directory}/{$hash}.{$ext}";

                return self::putContents($path, $raw, $headerMime, $targetDisk);
            }

            return null;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function fileToDataUri(string $path): ?string
    {
        if (! is_file($path)) {
            return null;
        }

        $mime = mime_content_type($path) ?: 'image/png';
        $bytes = @file_get_contents($path);

        return $bytes ? 'data:' . $mime . ';base64,' . base64_encode($bytes) : null;
    }

    /**
     * Membaca aset gambar dari storage terkonfigurasi atau URL HTTP menjadi base64 data URI (untuk DomPDF).
     */
    public static function readImageDataUri(?string $url): ?string
    {
        if (! filled($url)) {
            return null;
        }

        if ($resolved = self::resolveDiskAndPath($url)) {
            [$disk, $path] = $resolved;
            try {
                if (Storage::disk($disk)->exists($path)) {
                    $bytes = Storage::disk($disk)->get($path);
                    if ($bytes) {
                        $finfo = new \finfo(FILEINFO_MIME_TYPE);
                        $mime = $finfo->buffer($bytes) ?: 'image/jpeg';
                        if (str_starts_with($mime, 'image/')) {
                            return 'data:' . $mime . ';base64,' . base64_encode($bytes);
                        }
                    }
                }
            } catch (\Throwable) {
                // Fallback ke HTTP di bawah bila perlu.
            }
        }

        if (app()->runningUnitTests()) {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            try {
                $resp = Http::timeout(4)->get($url);
                if ($resp->successful() && str_starts_with((string) $resp->header('Content-Type'), 'image/')) {
                    $mime = strtok((string) $resp->header('Content-Type'), ';');

                    return 'data:' . $mime . ';base64,' . base64_encode($resp->body());
                }
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }
}
