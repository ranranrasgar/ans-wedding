<?php

namespace App\Http\Controllers;

use App\Models\Setting;

/** Web App Manifest (PWA); nama aplikasi mengikuti Pengaturan admin. */
class ManifestController extends Controller
{
    public function __invoke()
    {
        $name = Setting::value('site_name');

        return response()->json([
            'name' => $name,
            'short_name' => mb_strlen($name) > 12 ? 'Ans Wedding' : $name,
            'description' => Setting::value('site_tagline'),
            'id' => '/',
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#ffffff',
            'theme_color' => '#470519',
            'lang' => 'id',
            'icons' => [
                ['src' => '/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => '/icons/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => '/icons/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
