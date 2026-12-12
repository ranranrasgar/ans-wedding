<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Mengoptimalkan upload gambar (koreksi orientasi EXIF, resize proporsional beresolusi tinggi,
 * dan kompresi JPEG/PNG tajam) lalu menyimpannya melalui MediaStorage (disk public / Cloudflare R2).
 */
class ImageUploader
{
    public static function replacePublic(
        UploadedFile $file,
        string $directory,
        ?string $currentUrl = null,
        int $maxDimension = 1600,
        int $quality = 88,
    ): string {
        $directory = trim($directory, '/');
        $raw = @file_get_contents($file->getRealPath());
        $optimized = $raw
            ? self::optimizeBytes($raw, (string) $file->getMimeType(), $maxDimension, $quality, self::readExifOrientation($file->getRealPath()), ($file->getSize() ?: 0) > 450 * 1024)
            : null;

        if ($optimized) {
            $newUrl = MediaStorage::putContents(
                $directory . '/' . Str::random(40) . '.' . $optimized['ext'],
                $optimized['bytes'],
                $optimized['mime'],
            );
        } else {
            $newUrl = MediaStorage::storeUploadedFile($file, $directory);
        }

        if ($currentUrl && $currentUrl !== $newUrl) {
            MediaStorage::deleteByUrl($currentUrl);
        }

        return $newUrl;
    }

    /**
     * Mengoptimalkan raw bytes gambar menjadi JPEG/PNG resolusi tajam tanpa melebihi $maxDimension.
     *
     * @return array{bytes: string, ext: string, mime: string}|null
     */
    public static function optimizeBytes(
        string $raw,
        ?string $mime = null,
        int $maxDimension = 1600,
        int $quality = 88,
        ?int $orientation = null,
        bool $forceEncodeSmall = false,
    ): ?array {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $image = @imagecreatefromstring($raw);
        if (! $image) {
            return null;
        }

        if ($orientation && $orientation !== 1) {
            $image = self::rotateImage($image, $orientation);
        }

        $origW = imagesx($image);
        $origH = imagesy($image);
        $needsResize = $origW > $maxDimension || $origH > $maxDimension;

        if (! $needsResize && ! $forceEncodeSmall) {
            return null;
        }

        if ($needsResize) {
            $scale = min($maxDimension / max(1, $origW), $maxDimension / max(1, $origH));
            $targetW = max(1, (int) round($origW * $scale));
            $targetH = max(1, (int) round($origH * $scale));
        } else {
            $targetW = $origW;
            $targetH = $origH;
        }

        $mimeLower = strtolower((string) $mime);
        $hasAlpha = in_array($mimeLower, ['image/png', 'image/webp'], true) && self::hasTransparency($image, $origW, $origH);

        $canvas = imagecreatetruecolor($targetW, $targetH);
        if ($hasAlpha) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefilledrectangle($canvas, 0, 0, $targetW, $targetH, $transparent);
        } else {
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $targetW, $targetH, $white);
        }

        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

        ob_start();
        if ($hasAlpha) {
            imagepng($canvas, null, 7);
            $ext = 'png';
            $outMime = 'image/png';
        } else {
            imagejpeg($canvas, null, $quality);
            $ext = 'jpg';
            $outMime = 'image/jpeg';
        }
        $encoded = ob_get_clean();

        unset($image, $canvas);

        if (! $encoded) {
            return null;
        }

        return ['bytes' => $encoded, 'ext' => $ext, 'mime' => $outMime];
    }

    private static function readExifOrientation(string $filePath): int
    {
        if (! function_exists('exif_read_data') || ! is_file($filePath)) {
            return 1;
        }

        $exif = @exif_read_data($filePath);

        return (int) ($exif['Orientation'] ?? 1);
    }

    private static function rotateImage(\GdImage $image, int $orientation): \GdImage
    {
        $rotated = match ($orientation) {
            3 => @imagerotate($image, 180, 0),
            6 => @imagerotate($image, -90, 0),
            8 => @imagerotate($image, 90, 0),
            default => false,
        };

        return $rotated instanceof \GdImage ? $rotated : $image;
    }

    private static function hasTransparency(\GdImage $image, int $w, int $h): bool
    {
        if (! imageistruecolor($image) && imagecolortransparent($image) >= 0) {
            return true;
        }

        $stepX = max(1, intdiv($w, 12));
        $stepY = max(1, intdiv($h, 12));
        for ($x = 0; $x < $w; $x += $stepX) {
            for ($y = 0; $y < $h; $y += $stepY) {
                if (((imagecolorat($image, $x, $y) >> 24) & 0x7F) > 0) {
                    return true;
                }
            }
        }

        return false;
    }
}
