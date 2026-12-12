<?php

namespace App\Support;

/**
 * Definisi template siap pakai, seksi layout yang dapat dikustomisasi urutan/visibilitasnya,
 * serta pilihan soundtrack bawaan untuk surat undangan digital.
 */
class InvitationTemplates
{
    public const RESERVED_SUBDOMAINS = [
        'www', 'mail', 'smtp', 'imap', 'pop', 'ftp', 'cpanel', 'webmail',
        'ns1', 'ns2', 'admin', 'api', 'cdn', 'app', 'mitra', 'assets',
        'static', 'ans', 'answedding', 'localhost', 'staging', 'dev',
    ];

    public const TEMPLATES = [
        'classic-burgundy' => [
            'name' => 'Classic Burgundy Luxury',
            'tagline' => 'Elegan bernuansa marun klasik & aksen emas hangat.',
            'primary_color' => '#470519',
            'accent_color' => '#8A6B3F',
            'surface_color' => '#FFF8F8',
            'card_color' => '#FFFFFF',
            'text_color' => '#1F1B1C',
            'font_pair' => 'playfair',
            'hero_style' => 'split',
        ],
        'botanical-sage' => [
            'name' => 'Botanical Sage Garden',
            'tagline' => 'Segar romantis untuk konsep garden party & intimate.',
            'primary_color' => '#264638',
            'accent_color' => '#9E7D4B',
            'surface_color' => '#F4F8F5',
            'card_color' => '#FFFFFF',
            'text_color' => '#1B2822',
            'font_pair' => 'cormorant',
            'hero_style' => 'centered',
        ],
        'minimalist-ivory' => [
            'name' => 'Editorial Minimalist Ivory',
            'tagline' => 'Bersih, modern, editorial tanpa banyak ornamen.',
            'primary_color' => '#22211D',
            'accent_color' => '#715B35',
            'surface_color' => '#FAF9F6',
            'card_color' => '#FFFFFF',
            'text_color' => '#1C1C18',
            'font_pair' => 'plus-jakarta',
            'hero_style' => 'centered',
        ],
        'javanese-royal' => [
            'name' => 'Royal Heritage Nusantara',
            'tagline' => 'Klasik berwibawa dengan palet sogan & emas keraton.',
            'primary_color' => '#3B1D12',
            'accent_color' => '#B88933',
            'surface_color' => '#FBF6EE',
            'card_color' => '#FFFDF9',
            'text_color' => '#241610',
            'font_pair' => 'playfair',
            'hero_style' => 'ornament',
        ],
    ];

    public const DEFAULT_SECTIONS = [
        ['key' => 'hero', 'label' => 'Sampul & Judul Pembuka', 'enabled' => true],
        ['key' => 'quote', 'label' => 'Ayat Suci / Kutipan Cinta', 'enabled' => true],
        ['key' => 'couple', 'label' => 'Profil Kedua Mempelai', 'enabled' => true],
        ['key' => 'countdown', 'label' => 'Hitung Mundur Acara', 'enabled' => true],
        ['key' => 'events', 'label' => 'Jadwal Akad & Resepsi', 'enabled' => true],
        ['key' => 'story', 'label' => 'Kisah Cinta', 'enabled' => true],
        ['key' => 'gallery', 'label' => 'Galeri Foto & Album', 'enabled' => true],
        ['key' => 'rsvp', 'label' => 'RSVP & Ucapan Tamu', 'enabled' => true],
        ['key' => 'gift', 'label' => 'Amplop Digital / Kado', 'enabled' => true],
    ];

    public const SOUNDTRACK_PRESETS = [
        'romantic-piano' => 'Romantic Piano Waltz (Bawaan)',
        'harp-serenade' => 'Harp Serenade Garden (Bawaan)',
        'acoustic-warmth' => 'Acoustic Sunset Chimes (Bawaan)',
        'custom' => 'Upload Audio Sendiri / URL MP3',
    ];

    public const FONT_PAIRS = [
        'playfair' => 'Playfair Display & Inter (Klasik Mewah)',
        'cormorant' => 'Cormorant Garamond & Inter (Editorial Romantis)',
        'plus-jakarta' => 'Plus Jakarta Sans & Playfair (Modern Minimalis)',
    ];

    public const HERO_STYLES = [
        'centered' => 'Tengah Simetris (Portrait / Monogram)',
        'split' => 'Split 2 Kolom (Foto & Tipografi)',
        'ornament' => 'Bingkai Klasik / Tanpa Foto Pribadi Ready',
    ];

    public static function themeFor(string $templateKey, array $overrides = []): array
    {
        $base = self::TEMPLATES[$templateKey] ?? self::TEMPLATES['classic-burgundy'];

        return array_merge($base, array_filter($overrides, fn ($v) => $v !== null && $v !== ''));
    }

    /** Memastikan daftar section lengkap & terurut rapi. */
    public static function normalizeSections(?array $input): array
    {
        $defaultsByKey = collect(self::DEFAULT_SECTIONS)->keyBy('key');
        if (empty($input)) {
            return self::DEFAULT_SECTIONS;
        }

        $seen = [];
        $result = [];

        foreach ($input as $row) {
            $key = is_array($row) ? ($row['key'] ?? null) : null;
            if (! $key || ! $defaultsByKey->has($key) || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $result[] = [
                'key' => $key,
                'label' => $defaultsByKey[$key]['label'],
                'enabled' => ! empty($row['enabled']),
            ];
        }

        foreach (self::DEFAULT_SECTIONS as $default) {
            if (! isset($seen[$default['key']])) {
                $result[] = $default;
            }
        }

        return $result;
    }

    /** Mengubah masukan subdomain menjadi label DNS yang valid (a-z, 0-9, '-'). */
    public static function normalizeSubdomain(string $raw): string
    {
        $clean = strtolower(trim($raw));
        $clean = str_replace(['_', ' '], '-', $clean);
        $clean = preg_replace('/[^a-z0-9-]/', '', $clean) ?? '';
        $clean = preg_replace('/-+/', '-', $clean) ?? '';

        return trim($clean, '-');
    }
}
