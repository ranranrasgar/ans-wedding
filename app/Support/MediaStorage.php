<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Manajemen terpusat penyimpanan media (gambar, video, audio, dokumen)
 * ke disk terkonfigurasi (`public` lokal atau `r2` Cloudflare R2).
 */
class MediaStorage
{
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

        return rtrim((string) Storage::disk($disk)->url($path), '/');
    }

    /**
     * Memetakan URL tersimpan (/storage/... atau https://pub-...r2.dev/...) ke [disk, relativePath].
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

    public static function deleteByUrl(?string $url): void
    {
        $resolved = self::resolveDiskAndPath($url);
        if (! $resolved) {
            return;
        }

        [$disk, $path] = $resolved;
        try {
            Storage::disk($disk)->delete($path);
        } catch (\Throwable) {
            // Abaikan bila file lama sudah tidak ada atau tidak dapat diakses.
        }
    }

    public static function putContents(string $path, string $contents, ?string $mimeType = null): string
    {
        $disk = self::diskName();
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
        self::deleteByUrl($currentUrl);

        return self::storeUploadedFile($file, $directory);
    }

    /**
     * Membaca file gambar lokal (mis. logo aplikasi di public/) menjadi base64 data URI.
     */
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
