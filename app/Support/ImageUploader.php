<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Mengoptimalkan upload gambar di server (koreksi orientasi EXIF, resize proporsional beresolusi tinggi,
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
        MediaStorage::deleteByUrl($currentUrl);

        $directory = trim($directory, '/');
        $raw = @file_get_contents($file->getRealPath());
        $image = ($raw && function_exists('imagecreatefromstring')) ? @imagecreatefromstring($raw) : false;

        if (! $image) {
            return MediaStorage::storeUploadedFile($file, $directory);
        }

        $image = self::applyExifOrientation($image, $file);
        $origW = imagesx($image);
        $origH = imagesy($image);

        $needsResize = $origW > $maxDimension || $origH > $maxDimension;
        $isHeavy = ($file->getSize() ?: 0) > 450 * 1024;

        // Gambar kecil (mis. ikon/mock test) yang sudah ringan cukup diteruskan langsung tanpa re-encode.
        if (! $needsResize && ! $isHeavy) {
            return MediaStorage::storeUploadedFile($file, $directory);
        }

        if ($needsResize) {
            $scale = min($maxDimension / max(1, $origW), $maxDimension / max(1, $origH));
            $targetW = max(1, (int) round($origW * $scale));
            $targetH = max(1, (int) round($origH * $scale));
        } else {
            $targetW = $origW;
            $targetH = $origH;
        }

        $mime = strtolower((string) $file->getMimeType());
        $hasAlpha = in_array($mime, ['image/png', 'image/webp'], true) && self::hasTransparency($image, $origW, $origH);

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

        if (! $encoded) {
            return MediaStorage::storeUploadedFile($file, $directory);
        }

        return MediaStorage::putContents(
            $directory . '/' . Str::random(40) . '.' . $ext,
            $encoded,
            $outMime,
        );
    }

    private static function applyExifOrientation(\GdImage $image, UploadedFile $file): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($file->getRealPath());
        $orientation = (int) ($exif['Orientation'] ?? 1);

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
