<?php

namespace App\Support;

/**
 * Kurasi nama layanan, satuan, dan foto terverifikasi (HTTP 200) yang selaras per kategori.
 */
class WeddingCatalogDefaults
{
    public const BROKEN_OR_OFFTOPIC_URLS = [
        'photo-1505934333218-8fe21ff8ce23',
        'photo-1620662736427-b8a198f52ed2',
        'photo-1487412720507-e7ab37603c6f',
    ];

    public const CATEGORY_SERVICES = [
        'catering' => [
            ['name' => 'Paket Katering Prasmanan', 'unit' => 'pax', 'price_min' => 85_000, 'price_max' => 350_000, 'price_type' => 'starting_from'],
            ['name' => 'Buffet Resepsi Elegan', 'unit' => 'pax', 'price_min' => 120_000, 'price_max' => 450_000, 'price_type' => 'starting_from'],
            ['name' => 'Gubukan Kuliner Nusantara', 'unit' => 'event', 'price_min' => 4_500_000, 'price_max' => 18_000_000, 'price_type' => 'fixed'],
            ['name' => 'Catering Akad & Family Dinner', 'unit' => 'event', 'price_min' => 5_000_000, 'price_max' => 25_000_000, 'price_type' => 'fixed'],
            ['name' => 'Menu VIP & Dessert Corner', 'unit' => 'event', 'price_min' => 6_000_000, 'price_max' => 22_000_000, 'price_type' => 'starting_from'],
        ],
        'dekorasi' => [
            ['name' => 'Dekorasi Pelaminan Mewah', 'unit' => 'event', 'price_min' => 12_000_000, 'price_max' => 45_000_000, 'price_type' => 'starting_from'],
            ['name' => 'Dekorasi Taman Outdoor', 'unit' => 'event', 'price_min' => 10_000_000, 'price_max' => 35_000_000, 'price_type' => 'starting_from'],
            ['name' => 'Dekorasi Akad Minimalis', 'unit' => 'event', 'price_min' => 6_500_000, 'price_max' => 18_000_000, 'price_type' => 'fixed'],
            ['name' => 'Lighting & Floral Arch Resepsi', 'unit' => 'event', 'price_min' => 8_000_000, 'price_max' => 28_000_000, 'price_type' => 'starting_from'],
            ['name' => 'Dekorasi Ballroom Eksklusif', 'unit' => 'event', 'price_min' => 18_000_000, 'price_max' => 60_000_000, 'price_type' => 'starting_from'],
        ],
        'make-up' => [
            ['name' => 'Rias Pengantin Adat', 'unit' => 'event', 'price_min' => 4_500_000, 'price_max' => 18_000_000, 'price_type' => 'starting_from'],
            ['name' => 'Bridal Make Up Modern', 'unit' => 'event', 'price_min' => 5_000_000, 'price_max' => 20_000_000, 'price_type' => 'fixed'],
            ['name' => 'Make Up Akad & Resepsi', 'unit' => 'event', 'price_min' => 6_500_000, 'price_max' => 22_000_000, 'price_type' => 'fixed'],
            ['name' => 'Hairdo & Hijab Do Pengantin', 'unit' => 'sesi', 'price_min' => 2_500_000, 'price_max' => 8_000_000, 'price_type' => 'fixed'],
            ['name' => 'Make Up Orang Tua & Bridesmaid', 'unit' => 'event', 'price_min' => 3_000_000, 'price_max' => 10_000_000, 'price_type' => 'starting_from'],
        ],
        'dokumentasi' => [
            ['name' => 'Dokumentasi Foto & Video', 'unit' => 'event', 'price_min' => 5_500_000, 'price_max' => 22_000_000, 'price_type' => 'starting_from'],
            ['name' => 'Paket Pre-wedding Outdoor', 'unit' => 'sesi', 'price_min' => 3_500_000, 'price_max' => 12_000_000, 'price_type' => 'fixed'],
            ['name' => 'Cinematic Wedding Film', 'unit' => 'event', 'price_min' => 7_500_000, 'price_max' => 25_000_000, 'price_type' => 'fixed'],
            ['name' => 'Liputan Akad & Resepsi Lengkap', 'unit' => 'event', 'price_min' => 6_000_000, 'price_max' => 18_000_000, 'price_type' => 'fixed'],
            ['name' => 'Same Day Edit & Photobooth', 'unit' => 'event', 'price_min' => 4_000_000, 'price_max' => 14_000_000, 'price_type' => 'starting_from'],
        ],
        'hiburan' => [
            ['name' => 'Hiburan Akustik Wedding', 'unit' => 'event', 'price_min' => 3_500_000, 'price_max' => 12_000_000, 'price_type' => 'fixed'],
            ['name' => 'MC Pernikahan Profesional', 'unit' => 'event', 'price_min' => 2_500_000, 'price_max' => 8_500_000, 'price_type' => 'fixed'],
            ['name' => 'Live Band & Singer Resepsi', 'unit' => 'event', 'price_min' => 6_000_000, 'price_max' => 20_000_000, 'price_type' => 'starting_from'],
            ['name' => 'Strings Quartet Elegan', 'unit' => 'jam', 'price_min' => 3_000_000, 'price_max' => 9_000_000, 'price_type' => 'hourly'],
            ['name' => 'Sound System & Entertainer', 'unit' => 'event', 'price_min' => 4_500_000, 'price_max' => 15_000_000, 'price_type' => 'fixed'],
        ],
    ];

    public const CATEGORY_IMAGES = [
        'catering' => [
            'https://images.unsplash.com/photo-1555244162-803834f70033?w=800&q=80',
            'https://images.unsplash.com/photo-1544025162-d76694265947?w=800&q=80',
            'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80',
            'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=800&q=80',
            'https://images.unsplash.com/photo-1617813437449-c4f8f233dcd6?w=800&q=80',
        ],
        'dekorasi' => [
            'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=80',
            'https://images.unsplash.com/photo-1670529776180-60e4132ab90c?w=800&q=80',
            'https://images.unsplash.com/photo-1781268520671-6b59d4c6d83b?w=800&q=80',
            'https://images.unsplash.com/photo-1792545410002-bb3b6deb83b3?w=800&q=80',
            'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80',
        ],
        'make-up' => [
            'https://images.unsplash.com/photo-1743779622035-c52b3d5267ce?w=800&q=80',
            'https://images.unsplash.com/photo-1780540631334-84960e9b1f58?w=800&q=80',
            'https://images.unsplash.com/photo-1596704017254-9b121068fb31?w=800&q=80',
            'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=800&q=80',
            'https://images.unsplash.com/photo-1542042161784-26ab9e041e89?w=800&q=80',
        ],
        'dokumentasi' => [
            'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80',
            'https://images.unsplash.com/photo-1532712938310-34cb3982ef74?w=800&q=80',
            'https://images.unsplash.com/photo-1537633552985-df8429e8048b?w=800&q=80',
            'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&q=80',
            'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=800&q=80',
            'https://images.unsplash.com/photo-1509927083803-4bd519298ac4?w=800&q=80',
            'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=800&q=80',
        ],
        'hiburan' => [
            'https://images.unsplash.com/photo-1542492688-75a823ab9f76?w=800&q=80',
            'https://images.unsplash.com/photo-1586898127428-1ccbf5364bd4?w=800&q=80',
            'https://images.unsplash.com/flagged/photo-1557831521-926a6408eb92?w=800&q=80',
            'https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?w=800&q=80',
            'https://images.unsplash.com/photo-1792771977643-f6775f677569?w=800&q=80',
        ],
    ];

    /** @return list<string> */
    public static function imagesForCategory(?string $slug): array
    {
        return self::CATEGORY_IMAGES[$slug ?? ''] ?? self::showcaseImages();
    }

    /** @return list<string> */
    public static function showcaseImages(): array
    {
        return array_values(array_merge(
            self::CATEGORY_IMAGES['dekorasi'],
            self::CATEGORY_IMAGES['dokumentasi'],
            [self::CATEGORY_IMAGES['catering'][0], self::CATEGORY_IMAGES['catering'][4]],
        ));
    }

    public static function isBrokenOrOfftopic(?string $url): bool
    {
        if (! filled($url)) {
            return true;
        }

        foreach (self::BROKEN_OR_OFFTOPIC_URLS as $bad) {
            if (str_contains($url, $bad)) {
                return true;
            }
        }

        return false;
    }
}
