<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;

/**
 * Mengimpor seluruh katalog paket pernikahan & price list layanan satuan dari brosur resmi ANS
 * ke vendor ANS secara idempoten, termasuk mengunggah thumbnail produk/paket ke Cloudflare R2 / public disk.
 */
class AnsBrochureCatalog
{
    public const TARGET_VENDOR_ID = '01a268af-196e-7b47-afb1-9227bd5dec6f';

    /** @var list<string> */
    public const DUMMY_SERVICE_NAMES = [
        'Paket Katering Prasmanan Gorontalo',
        'Dokumentasi Foto & Video Gorontalo',
    ];

    /** @var list<string> */
    public const DUMMY_PACKAGE_NAMES = [
        'Paket Paket Hemat Bima',
    ];

    public static function assetDir(): string
    {
        return database_path('seeders/assets/ans');
    }

    /**
     * Definisi layanan price list satuan aktif (berdasarkan harga eksplisit di brosur)
     * plus komponen rincian paket (`status = inactive`, `price = 0`) untuk tab Detail Paket.
     *
     * @return list<array<string, mixed>>
     */
    public static function serviceDefinitions(): array
    {
        return [
            // === 5 LAYANAN SATUAN RESMI (AKTIF) ===
            [
                'slug' => 'ans-paket-make-up-pengantin-lengkap',
                'name' => 'Paket Make Up Pengantin Lengkap (3 Kali Ganti)',
                'category' => 'make-up',
                'price' => 6_000_000,
                'price_type' => 'fixed',
                'unit' => 'event',
                'status' => 'active',
                'short_description' => '3x ganti busana, make up & baju akad resepsi, make up & busana ibu, 4 pager ayu, 4 pager bagus, plus bonus hand bouquet, softlens, henna & MUA.',
                'description' => "Paket Make Up Pengantin Ans Wedding Services:\n- 3 kali ganti busana pengantin\n- Make up akad & resepsi\n- Baju akad & resepsi\n- Make up & busana ibu (2 orang)\n- Make up & busana pager ayu (4 orang)\n- Busana pager bagus (4 orang)\n\nBonus Termasuk:\n- Hand bouquet\n- Softlens\n- Henna pengantin\n- Tim MUA profesional ANS",
                'media' => ['mua_showcase_6jt.jpg', 'mua_siger_smile.jpg', 'mua_siger_window.jpg', 'flyer_makeup_ans.jpg'],
            ],
            [
                'slug' => 'ans-catering-paket-1-ayam',
                'name' => 'Catering Paket 1 — Menu Ayam',
                'category' => 'catering',
                'price' => 30_000,
                'price_type' => 'fixed',
                'unit' => 'pax',
                'status' => 'active',
                'short_description' => 'Nasi putih, olahan daging ayam pilihan, daging ikan, sop, cah/salad, kerupuk, air mineral & aneka stall.',
                'description' => "Catering Paket 1 (Rp 30.000 / pax):\n- Nasi Putih\n- Daging Ayam (pilihan: Chicken Mushroom Nuts / Ayam Suir / Ayam Kodok / Ayam Kuluyu / Chicken Teriyaki / Ayam Bola-Bola)\n- Daging Ikan (pilihan: Kakap Asam Manis / Gurame Saos Tiram / Gurame Acar Kuning / Pepes Ikan)\n- Sop (pilihan: Sop Mutiara / Kimlo Sop / Sop Pengantin)\n- Cah & Salad (pilihan: Cah Jagung Manis / Cah Jagung Sosis / Gado-Gado / Salad Buah)\n- Kerupuk & Air Mineral\n- Stall (pilihan: Baso Tahu / Cuanki / Aneka Minuman / Es Krim / Puding / Buah Potong)",
                'media' => ['catering_table_setting.jpg', 'flyer_catering_menu.jpg'],
            ],
            [
                'slug' => 'ans-catering-paket-2-sapi-ayam',
                'name' => 'Catering Paket 2 — Menu Sapi & Ayam',
                'category' => 'catering',
                'price' => 35_000,
                'price_type' => 'fixed',
                'unit' => 'pax',
                'status' => 'active',
                'short_description' => 'Nasi putih, olahan daging sapi atau ayam, daging ikan, sop pengantin, cah/salad, kerupuk, air mineral & stall populer.',
                'description' => "Catering Paket 2 (Rp 35.000 / pax):\n- Nasi Putih\n- Daging Sapi (Beef Rollade / Sambal Goreng Daging / Beef Teriyaki / Rendang / Bistik Sapi) atau Daging Ayam lengkap\n- Daging Ikan (Kakap Asam Manis / Gurame Saos Tiram / Gurame Acar Kuning / Pepes Ikan Mas)\n- Sop (Sop Mutiara / Kimlo Sop / Sop Pengantin)\n- Cah & Salad (Cah Jagung Manis / Cah Jagung Sosis / Gado-Gado / Salad Buah)\n- Kerupuk & Air Mineral\n- Stall: Baso Tahu / Batagor, Soft Drink / Thai Tea & Green Tea, Es Krim / Buah Potong, Cuanki / Bakso Malang (atau opsi Baso Kuah & Aneka Jus Buah)",
                'media' => ['catering_gold_plates.jpg', 'flyer_catering_menu.jpg'],
            ],
            [
                'slug' => 'ans-catering-paket-2-sapi-premium',
                'name' => 'Catering Paket 2 Spesial — Menu Sapi Premium',
                'category' => 'catering',
                'price' => 40_000,
                'price_type' => 'fixed',
                'unit' => 'pax',
                'status' => 'active',
                'short_description' => 'Paket prasmanan daging sapi premium, daging ikan pilihan, sop, salad, gado-gado, kerupuk, air mineral & stall lengkap.',
                'description' => "Catering Paket 2 Spesial (Rp 40.000 / pax):\n- Nasi Putih\n- Daging Sapi Pilihan (Beef Rollade / Sambal Goreng Daging / Beef Teriyaki / Rendang / Bistik Sapi)\n- Daging Ikan Pilihan (Kakap Asam Manis / Gurame Saos Tiram / Gurame Acar Kuning / Pepes Ikan)\n- Sop (Sop Mutiara / Kimlo Sop / Sop Pengantin)\n- Cah & Salad (Cah Jagung Manis / Cah Jagung Sosis / Gado-Gado / Salad Buah / Salad Gado-Gado)\n- Kerupuk & Air Mineral\n- Stall Lengkap: Baso Tahu / Batagor, Soft Drink / Thai Tea & Green Tea, Es Krim / Buah Potong, Cuanki / Bakso Malang",
                'media' => ['catering_chef_live.jpg', 'catering_gold_plates.jpg', 'flyer_catering_menu.jpg'],
            ],
            [
                'slug' => 'ans-paket-catering-wedding',
                'name' => 'Paket Catering Wedding',
                'category' => 'catering',
                'price' => 17_500_000,
                'price_type' => 'starting_from',
                'unit' => 'paket',
                'status' => 'active',
                'short_description' => 'Paket catering prasmanan pernikahan lengkap untuk acara gedung maupun rumahan (penawaran terbaru brosur ANS Oktober 2024).',
                'description' => "Paket Catering Wedding mulai Rp 17.500.000:\n- Layanan prasmanan pernikahan lengkap oleh tim Ans Wedding Catering\n- Penataan meja buffet, pemanas (chafing dish), alat makan, dan pramusaji berpengalaman\n- Bonus koordinasi konsep & pendampingan acara (detail porsi dan menu disesuaikan kebutuhan tamu).",
                'media' => ['catering_chef_live.jpg', 'catering_table_setting.jpg', 'flyer_catering_menu.jpg'],
            ],

            // === KOMPONEN RINCIAN PAKET (NON-PUBLIK SATUAN) ===
            [
                'slug' => 'ans-komponen-makeup-akad',
                'name' => 'Make Up & Busana Akad (Pengantin, Ibu & Pager Ayu/Bagus)',
                'category' => 'make-up',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Make up & baju akad, busana ibu, pager ayu (2–4), pager bagus (2–4), hand bouquet, softlens & henna.',
                'description' => 'Rincian layanan rias dan busana yang tercakup di dalam paket pernikahan all-in Ans Wedding Services.',
                'media' => ['mua_siger_window.jpg'],
            ],
            [
                'slug' => 'ans-komponen-dekorasi-minimalis',
                'name' => 'Dekorasi Pelaminan & Taman Minimalis (4x3m / 6x3m)',
                'category' => 'dekorasi',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Dekorasi pelaminan 4x3m / 6x3m & taman, kursi pelaminan, red carpet, standing flower (2), gate lengkung, meja akad & welcome sign.',
                'description' => 'Rincian dekorasi gedung atau rumah untuk paket pernikahan Bronze & Intimate.',
                'media' => ['dekor_pelaminan_putih.jpg'],
            ],
            [
                'slug' => 'ans-komponen-dekorasi-eksklusif',
                'name' => 'Dekorasi Pelaminan Eksklusif & Photo Booth (6x8m / 8-10m)',
                'category' => 'dekorasi',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Pelaminan 6x8m hingga 8-10m, taman pelaminan, red carpet, standing flower, photo booth & gallery, lorong tamu & meja VIP.',
                'description' => 'Rincian dekorasi skala besar untuk paket Rubby, Promo 35 Jt, Paket Lengkap 40 Jt & Diamond.',
                'media' => ['dekor_ballroom_gold.jpg', 'dekor_pelaminan_putih.jpg'],
            ],
            [
                'slug' => 'ans-komponen-dokumentasi-wedding',
                'name' => 'Dokumentasi Foto & Video Wedding',
                'category' => 'dokumentasi',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Liputan foto & video akad hingga resepsi pernikahan beserta seluruh file master.',
                'description' => 'Dokumentasi lengkap hari pernikahan yang disertakan di paket Bronze, Intimate, dan Promo.',
                'media' => ['pkg_promo_35jt.jpg'],
            ],
            [
                'slug' => 'ans-komponen-dokumentasi-eksklusif',
                'name' => 'Dokumentasi Prewedding, Foto & Video + Album Box 16R',
                'category' => 'dokumentasi',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Foto prewedding, foto & video wedding, pembesaran 16R (1), 2 album dalam 1 box eksklusif, pembesaran 5R (5) & file flash disk.',
                'description' => 'Paket dokumentasi eksklusif yang termasuk di dalam paket Rubby, Paket 40 Jt, dan Diamond.',
                'media' => ['pkg_diamond_75jt.jpg'],
            ],
            [
                'slug' => 'ans-komponen-mc-akad-resepsi',
                'name' => 'MC Akad, Adat & Resepsi',
                'category' => 'hiburan',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Memandu jalannya prosesi akad nikah, upacara adat Sunda, hingga resepsi sampai selesai.',
                'description' => 'Pembawa acara profesional berpengalaman untuk rangkaian akad, adat, dan resepsi.',
                'media' => ['pkg_bronze_15jt.jpg'],
            ],
            [
                'slug' => 'ans-komponen-musik-wo',
                'name' => 'Music Entertainment, Sound System & Wedding Organizer',
                'category' => 'hiburan',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Live music akustik/dangdut (3-4 personil), sound system hingga 3000W, tim WO (3 personil), rundown, HT, digital guest book & bonus adat.',
                'description' => 'Layanan hiburan musik, audio, dan tim Wedding Organizer yang menyertai paket lengkap ANS.',
                'media' => ['pkg_diamond_75jt.jpg'],
            ],
            [
                'slug' => 'ans-komponen-catering-all-in',
                'name' => 'Catering Prasmanan Wedding All-In',
                'category' => 'catering',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Sajian buffet pengantin lengkap nasi, daging sapi/ayam, ikan, sop, salad, stall & dessert, alat catering & pramusaji.',
                'description' => 'Layanan catering wedding yang sudah menjadi satu kesatuan di dalam paket All-In 300, 400, hingga 1000 pax.',
                'media' => ['catering_table_setting.jpg', 'catering_chef_live.jpg'],
            ],
            [
                'slug' => 'ans-komponen-venue-hotel-intimate',
                'name' => 'Venue Pasar Baru Hotel Bandung (The Aloen-Aloen) 100 Pax',
                'category' => 'complete-wedding',
                'price' => 0,
                'price_type' => 'fixed',
                'unit' => 'paket',
                'status' => 'inactive',
                'short_description' => 'Pemakaian venue intimate wedding untuk 100 tamu di Pasar Baru Hotel Bandung (The Aloen-Aloen).',
                'description' => 'Lokasi acara eksklusif untuk paket Intimate Wedding 100 Pax ANS.',
                'media' => ['mua_siger_window.jpg'],
            ],
        ];
    }

    /**
     * Definisi 6 paket pernikahan lengkap yang sudah dikonsolidasikan dan dideduplikasi dari brosur.
     *
     * @return list<array<string, mixed>>
     */
    public static function packageDefinitions(): array
    {
        return [
            [
                'slug' => 'ans-special-wedding-catering-promo-35-jt',
                'name' => 'Special Wedding & Catering — Promo 35 Jt',
                'category' => 'complete-wedding',
                'base_price' => 35_000_000,
                'original_price' => null,
                'guest_capacity' => 300,
                'wedding_style' => 'Modern',
                'featured' => true,
                'cover' => 'pkg_promo_35jt.jpg',
                'short_description' => 'Paket pernikahan all-in promo dengan Catering 300 pax, MUA @answedding, Dekorasi Gedung/Outdoor, Foto & Video, Musik Akustik/Dangdut, MC & Free Bakakak + Nasi Punar.',
                'description' => "Special Wedding & Catering — PROMO 35 JT:\n- MUA by @answedding\n- Decoration Gedung / Outdoor\n- Catering 300 pax\n- Dokumentasi Foto & Video\n- Music Akustik / Dangdut\n- MC Akad dan Resepsi\n\nFree:\n- Meeting 1x, Bakakak & Nasi Punar",
                'items' => [
                    ['slug' => 'ans-komponen-catering-all-in', 'notes' => 'Catering 300 pax'],
                    ['slug' => 'ans-komponen-dekorasi-eksklusif', 'notes' => 'Decoration Gedung / Outdoor'],
                    ['slug' => 'ans-paket-make-up-pengantin-lengkap', 'notes' => 'MUA by @answedding'],
                    ['slug' => 'ans-komponen-dokumentasi-wedding', 'notes' => 'Dokumentasi Foto & Video'],
                    ['slug' => 'ans-komponen-musik-wo', 'notes' => 'Music Akustik / Dangdut + Free Meeting 1x, Bakakak & Nasi Punar'],
                    ['slug' => 'ans-komponen-mc-akad-resepsi', 'notes' => 'MC Akad dan Resepsi'],
                ],
            ],
            [
                'slug' => 'ans-package-bronze-promo',
                'name' => 'Package Bronze — Promo Wedding',
                'category' => 'complete-wedding',
                'base_price' => 15_000_000,
                'original_price' => null,
                'guest_capacity' => 200,
                'wedding_style' => 'Modern Minimalist',
                'featured' => false,
                'cover' => 'pkg_bronze_15jt.jpg',
                'short_description' => 'Paket non-catering hemat: Make Up Akad & Ibu + 2 Pager Ayu/Bagus, Dekorasi Pelaminan 4x3/6x3m, Dokumentasi Foto & Video, MC Akad/Resepsi, plus Free Bakakak & Nasi Punar.',
                'description' => "Wedding Package Bronze (Rp 15.000.000):\n\nMAKEUP:\n- Make up akad & baju akad\n- Make up & busana ibu\n- Make up & busana pager ayu (2) & pager bagus (2)\n- Hand bouquet, softlens, henna\n\nDEKORASI:\n- Dekorasi pelaminan (4m x 3m / 6m x 3m) & taman pelaminan\n- Kursi pelaminan, jalur red carpet & standing flower (2)\n- Gate lengkung, meja penerima tamu, meja akad, welcome sign & artificial flower\n\nDOKUMENTASI & MC:\n- Dokumentasi foto & video\n- MC akad, adat dan resepsi\n\nFREE:\n- Meeting pihak keluarga 1x, Bakakak & Nasi Punar",
                'items' => [
                    ['slug' => 'ans-komponen-makeup-akad', 'notes' => 'Make up & baju akad, busana ibu, 2 pager ayu, 2 pager bagus, hand bouquet, softlens & henna'],
                    ['slug' => 'ans-komponen-dekorasi-minimalis', 'notes' => 'Pelaminan 4x3m / 6x3m, kursi, red carpet, standing flower (2), gate & welcome sign'],
                    ['slug' => 'ans-komponen-dokumentasi-wedding', 'notes' => 'Dokumentasi foto & video'],
                    ['slug' => 'ans-komponen-mc-akad-resepsi', 'notes' => 'MC akad, adat & resepsi + Free Meeting 1x, Bakakak & Nasi Punar'],
                ],
            ],
            [
                'slug' => 'ans-package-rubby-promo',
                'name' => 'Package Rubby — Promo Wedding',
                'category' => 'complete-wedding',
                'base_price' => 25_000_000,
                'original_price' => 30_000_000,
                'guest_capacity' => 400,
                'wedding_style' => 'Modern',
                'featured' => true,
                'cover' => 'pkg_rubby_25jt.jpg',
                'short_description' => 'Paket lengkap non-catering promo (dari Rp 30 Jt menjadi Rp 25 Jt): Make Up, Pelaminan 6x8m, Prewedding & Album Box Eksklusif, Entertainment, MC + Adat, WO, Wedding Cake & Digital Guest Book.',
                'description' => "Wedding Package Rubby — PROMO 25 JT (Normal Rp 30.000.000):\n\nMAKEUP:\n- Make up & baju akad, make up & busana ibu\n- Pager ayu (4) & busana pager bagus (4), hand bouquet, softlens, henna, MUA\n\nDEKORASI:\n- Dekorasi pelaminan 6m x 8m, jalur red carpet & standing flower\n- Photo booth & gallery, lorong & penerima tamu\n\nDOKUMENTASI:\n- Foto prewedding, foto & video wedding\n- Pembesaran 16R (1), album 2 buah dalam 1 box eksklusif, pembesaran 5R (5) & file flash disk\n\nMC, ENTERTAINMENT & WO:\n- MC akad, adat & resepsi + Upacara Adat\n- Music entertainment (3 person)\n- Wedding Organizer: meeting 2x, penyusunan rundown, konsultasi konsep & handy talkie\n- Other Services & Free: digital guest book, wedding cake, Free Meeting 1x, Bakakak & Nasi Punar",
                'items' => [
                    ['slug' => 'ans-paket-make-up-pengantin-lengkap', 'notes' => 'Make up & baju akad/ibu, pager ayu (4), pager bagus (4), hand bouquet, softlens & henna'],
                    ['slug' => 'ans-komponen-dekorasi-eksklusif', 'notes' => 'Dekorasi pelaminan 6x8m, photo booth & gallery, lorong penerima tamu'],
                    ['slug' => 'ans-komponen-dokumentasi-eksklusif', 'notes' => 'Prewedding, foto & video wedding, 16R, 2 album box eksklusif, 5R x5 & flash disk'],
                    ['slug' => 'ans-komponen-mc-akad-resepsi', 'notes' => 'MC akad, adat, resepsi & Upacara Adat'],
                    ['slug' => 'ans-komponen-musik-wo', 'notes' => 'Music entertainment (3 person), tim WO, HT, digital guest book, wedding cake, Bakakak & Nasi Punar'],
                ],
            ],
            [
                'slug' => 'ans-intimate-wedding-hotel-100-pax',
                'name' => 'Intimate Wedding 100 Pax — Pasar Baru Hotel Bandung',
                'category' => 'complete-wedding',
                'base_price' => 25_500_000,
                'original_price' => null,
                'guest_capacity' => 100,
                'wedding_style' => 'Modern Minimalist',
                'featured' => false,
                'cover' => 'mua_siger_window.jpg',
                'short_description' => 'Paket Intimate Wedding untuk 100 tamu di Pasar Baru Hotel Bandung (The Aloen-Aloen) lengkap Make Up, Dekorasi Pelaminan, Foto & Video serta MC.',
                'description' => "Intimate Wedding For 100 Pax (Rp 25.500.000):\nVenue: Pasar Baru Hotel Bandung (The Aloen-Aloen)\n\nMAKEUP:\n- Make up akad & baju akad\n- Make up & busana ibu, pager ayu (2) & pager bagus (2)\n- Hand bouquet, softlens, henna\n\nDEKORASI:\n- Dekorasi pelaminan (4m x 3m / 6m x 3m) & taman pelaminan\n- Kursi pelaminan, jalur red carpet & standing flower (2)\n- Gate lengkung & meja penerima tamu, meja akad, welcome sign & artificial flower\n\nDOKUMENTASI & MC:\n- Foto & video wedding\n- MC akad, adat dan resepsi + meeting pihak keluarga",
                'items' => [
                    ['slug' => 'ans-komponen-venue-hotel-intimate', 'notes' => 'Venue Pasar Baru Hotel Bandung (The Aloen-Aloen) 100 Pax'],
                    ['slug' => 'ans-komponen-makeup-akad', 'notes' => 'Make up & baju akad, busana ibu, 2 pager ayu, 2 pager bagus, softlens & henna'],
                    ['slug' => 'ans-komponen-dekorasi-minimalis', 'notes' => 'Dekorasi pelaminan 4x3m / 6x3m, red carpet, gate lengkung & meja akad'],
                    ['slug' => 'ans-komponen-dokumentasi-wedding', 'notes' => 'Dokumentasi foto & video'],
                    ['slug' => 'ans-komponen-mc-akad-resepsi', 'notes' => 'MC akad, adat & resepsi + meeting keluarga'],
                ],
            ],
            [
                'slug' => 'ans-paket-lengkap-katering-400-pax',
                'name' => 'Paket Lengkap + Katering 400 Pax',
                'category' => 'complete-wedding',
                'base_price' => 40_000_000,
                'original_price' => null,
                'guest_capacity' => 400,
                'wedding_style' => 'Glamour',
                'featured' => false,
                'cover' => 'mua_siger_smile.jpg',
                'short_description' => 'Paket Lengkap All-In dengan Katering 400 pax, Foto Prewedding, MUA by Ans Wedding Service, Dekorasi Gedung/Outdoor, Musik Akustik/Dangdut, Foto & Video, MC & Bonus.',
                'description' => "Paket Lengkap Rp 40.000.000 + Katering 400 Pax:\n- Katering prasmanan 400 pax\n- Foto prewedding + dokumentasi foto & video\n- MUA by Ans Wedding Service\n- Dekorasi gedung & outdoor\n- Musik akustik / dangdut\n- MC akad & resepsi\n- Meeting 1x\n\nBONUS:\n- Bakakak & Nasi Punar",
                'items' => [
                    ['slug' => 'ans-komponen-catering-all-in', 'notes' => 'Katering 400 pax lengkap'],
                    ['slug' => 'ans-paket-make-up-pengantin-lengkap', 'notes' => 'MUA by Ans Wedding Service'],
                    ['slug' => 'ans-komponen-dekorasi-eksklusif', 'notes' => 'Dekorasi gedung & outdoor'],
                    ['slug' => 'ans-komponen-dokumentasi-eksklusif', 'notes' => 'Foto prewedding & dokumentasi foto video'],
                    ['slug' => 'ans-komponen-mc-akad-resepsi', 'notes' => 'MC akad & resepsi + Bonus Bakakak & Nasi Punar'],
                    ['slug' => 'ans-komponen-musik-wo', 'notes' => 'Musik akustik / dangdut + meeting 1x'],
                ],
            ],
            [
                'slug' => 'ans-paket-diamond-1000-pax',
                'name' => 'Paket Diamond — All-In + Catering 1000 Pax',
                'category' => 'complete-wedding',
                'base_price' => 75_000_000,
                'original_price' => null,
                'guest_capacity' => 1000,
                'wedding_style' => 'Glamour',
                'featured' => true,
                'cover' => 'pkg_diamond_75jt.jpg',
                'short_description' => 'Paket puncak All-In 1000 pax lengkap Catering Buffet + 2 Stall + 2 Dessert + Free 50 pax Coffee Break, MUA, Pelaminan 8-10m + Meja VIP, Dokumentasi Box Eksklusif, Entertainment 4 Person + Sound 3000W & WO 3 Personil.',
                'description' => "Paket Diamond — Rp 75.000.000 (All-In 1000 Pax):\n\nCATERING 1000 PAX:\n- Nasi, aneka daging sapi, aneka ikan, aneka sayur, sop, salad, kerupuk & air mineral\n- 2 stall & 2 dessert\n- Free 50 pax coffee break, service & alat catering\n\nMAKEUP & BUSANA:\n- Make up & baju akad resepsi, ibu, pager ayu (4), pager bagus (4), hand bouquet, softlens, henna\n\nDEKORASI:\n- Dekorasi pelaminan 8 - 10 m & taman pelaminan\n- Jalur red carpet, standing flower, photo booth & gallery, lorong & penerima tamu\n- Dekorasi area catering & meja VIP pengantin & keluarga\n\nDOKUMENTASI, ENTERTAINMENT, MC & WO:\n- Foto prewedding, foto & video wedding, pembesaran 16R (1), 2 album box eksklusif, 5R (5) & file flash disk\n- MC akad, adat & resepsi\n- Music entertainment (4 person) & sound system 3000 watt\n- Wedding Organizer: 3 personil, meeting 2x, penyusunan rundown, konsultasi konsep & handy talkie",
                'items' => [
                    ['slug' => 'ans-komponen-catering-all-in', 'notes' => 'Catering 1000 pax + 2 stall, 2 dessert & Free 50 pax coffee break'],
                    ['slug' => 'ans-paket-make-up-pengantin-lengkap', 'notes' => 'Make up & baju akad resepsi, ibu, 4 pager ayu, 4 pager bagus, hand bouquet, softlens & henna'],
                    ['slug' => 'ans-komponen-dekorasi-eksklusif', 'notes' => 'Pelaminan 8-10m, photo booth, area catering & meja VIP pengantin/keluarga'],
                    ['slug' => 'ans-komponen-dokumentasi-eksklusif', 'notes' => 'Prewedding, foto & video wedding, 16R, 2 album box eksklusif, 5R x5 & flash disk'],
                    ['slug' => 'ans-komponen-musik-wo', 'notes' => 'Music entertainment (4 person), sound system 3000W & WO 3 personil'],
                    ['slug' => 'ans-komponen-mc-akad-resepsi', 'notes' => 'MC akad, adat & resepsi'],
                ],
            ],
        ];
    }

    public static function resolveTargetVendor(?string $identifier = null): Vendor
    {
        if (filled($identifier)) {
            return Vendor::where('id', $identifier)
                ->orWhere('slug', $identifier)
                ->orWhere('name', $identifier)
                ->firstOrFail();
        }

        return Vendor::find(self::TARGET_VENDOR_ID)
            ?? Vendor::where('slug', 'ans')->first()
            ?? Vendor::whereRaw('UPPER(name) = ?', ['ANS'])->firstOrFail();
    }

    /**
     * Membersihkan item dummy seeder lama di vendor ANS tanpa merusak booking/pembayaran asli.
     *
     * @return array{deleted_services: int, inactivated_services: int, deleted_packages: int, inactivated_packages: int, deleted_dummy_reviews: int}
     */
    public static function cleanupDummyItems(Vendor $vendor): array
    {
        $stats = [
            'deleted_services' => 0,
            'inactivated_services' => 0,
            'deleted_packages' => 0,
            'inactivated_packages' => 0,
            'deleted_dummy_reviews' => 0,
        ];

        $dummyServices = $vendor->services()
            ->whereIn('name', self::DUMMY_SERVICE_NAMES)
            ->get();

        foreach ($dummyServices as $service) {
            $stats['deleted_dummy_reviews'] += self::deleteSyntheticDummyReviews(
                Review::where('service_id', $service->id)->get()
            );

            $hasBookings = DB::table('booking_items')->where('service_id', $service->id)->exists();
            if ($hasBookings) {
                $service->update(['status' => 'inactive']);
                $stats['inactivated_services']++;
            } else {
                $service->delete();
                $stats['deleted_services']++;
            }
        }

        $dummyPackages = $vendor->packages()
            ->whereIn('name', self::DUMMY_PACKAGE_NAMES)
            ->get();

        foreach ($dummyPackages as $package) {
            $stats['deleted_dummy_reviews'] += self::deleteSyntheticDummyReviews(
                Review::where('package_id', $package->id)->get()
            );

            $hasBookedItems = DB::table('booking_items')
                ->whereIn('package_item_id', $package->items()->pluck('id'))
                ->exists();

            if ($hasBookedItems) {
                $package->update(['status' => 'inactive']);
                $stats['inactivated_packages']++;
            } else {
                $package->items()->delete();
                $package->update(['cover_url' => null, 'status' => 'inactive']);
                $package->delete();
                $stats['deleted_packages']++;
            }
        }

        $published = Review::where('vendor_id', $vendor->id)->where('status', 'published');
        $count = (clone $published)->count();
        $vendor->forceFill([
            'total_reviews' => $count,
            'average_rating' => $count > 0 ? round((float) (clone $published)->avg('rating'), 2) : 0,
        ])->saveQuietly();

        return $stats;
    }

    /**
     * Mengunggah semua aset gambar brosur terkurasi ke disk aktif dan mengembalikan peta `filename => publicUrl`.
     *
     * @return array<string, string>
     */
    public static function uploadAssets(bool $uploadMedia = true): array
    {
        $dir = self::assetDir();
        $urls = [];

        foreach (glob($dir . '/*.jpg') ?: [] as $filePath) {
            $name = basename($filePath);
            if (! $uploadMedia) {
                $urls[$name] = '/storage/vendors/ans/' . $name;
                continue;
            }

            $contents = file_get_contents($filePath);
            if ($contents === false || strlen($contents) === 0) {
                continue;
            }

            $urls[$name] = MediaStorage::putContents('vendors/ans/' . $name, $contents, 'image/jpeg');
        }

        return $urls;
    }

    /**
     * Mengimpor atau memperbarui seluruh layanan satuan, komponen paket, dan paket pernikahan untuk vendor ANS.
     *
     * @return array<string, mixed>
     */
    public static function syncVendorCatalog(Vendor $vendor, bool $cleanupDummy = true, bool $uploadMedia = true): array
    {
        $cleanupStats = $cleanupDummy ? self::cleanupDummyItems($vendor) : [];
        $categories = Category::whereNull('parent_id')->get()->keyBy('slug');
        $assetUrls = self::uploadAssets($uploadMedia);

        // Pastikan info kontak resmi brosur terisi bila sebelumnya kosong
        $contactPatch = [];
        if (! filled($vendor->phone)) {
            $contactPatch['phone'] = '081333335872';
        }
        if (! filled($vendor->address)) {
            $contactPatch['address'] = 'Jl. Griya Hamdan Asri No. 9, Parakansaat, Arcamanik, Bandung';
        }
        if (! empty($contactPatch)) {
            $vendor->update($contactPatch);
        }

        $servicesBySlug = [];
        $activeServiceCount = 0;
        $componentCount = 0;

        foreach (self::serviceDefinitions() as $def) {
            $cat = $categories->get($def['category']);
            if (! $cat) {
                throw new \RuntimeException("Kategori '{$def['category']}' belum tersedia di database.");
            }

            $service = Service::updateOrCreate(
                ['vendor_id' => $vendor->id, 'slug' => $def['slug']],
                [
                    'category_id' => $cat->id,
                    'name' => $def['name'],
                    'short_description' => $def['short_description'],
                    'description' => $def['description'],
                    'price' => $def['price'],
                    'price_type' => $def['price_type'],
                    'unit' => $def['unit'],
                    'status' => $def['status'],
                ]
            );

            // Sinkronkan media thumbnail produk tanpa menimbulkan file yatim
            $desiredUrls = [];
            foreach ($def['media'] as $idx => $assetFile) {
                $url = $assetUrls[$assetFile] ?? null;
                if ($url) {
                    $desiredUrls[] = [$url, $idx + 1, $assetFile];
                }
            }

            // Hapus media lama yang tidak termasuk daftar baru, lalu update/insert sort order
            $desiredUrlList = array_column($desiredUrls, 0);
            foreach ($service->media()->get() as $existingMedia) {
                if (! in_array($existingMedia->url, $desiredUrlList, true)) {
                    $existingMedia->delete();
                }
            }

            foreach ($desiredUrls as [$url, $sortOrder, $assetFile]) {
                ServiceMedia::updateOrCreate(
                    ['service_id' => $service->id, 'url' => $url],
                    [
                        'media_type' => 'image',
                        'alt_text' => $def['name'],
                        'sort_order' => $sortOrder,
                    ]
                );
            }

            $servicesBySlug[$def['slug']] = $service;
            if ($def['status'] === 'active') {
                $activeServiceCount++;
            } else {
                $componentCount++;
            }
        }

        $packageCount = 0;
        foreach (self::packageDefinitions() as $def) {
            $cat = $categories->get($def['category']);
            if (! $cat) {
                throw new \RuntimeException("Kategori '{$def['category']}' belum tersedia di database.");
            }

            $coverUrl = $assetUrls[$def['cover']] ?? null;
            $package = Package::updateOrCreate(
                ['vendor_id' => $vendor->id, 'slug' => $def['slug']],
                [
                    'category_id' => $cat->id,
                    'name' => $def['name'],
                    'short_description' => $def['short_description'],
                    'description' => $def['description'],
                    'cover_url' => $coverUrl,
                    'base_price' => $def['base_price'],
                    'original_price' => $def['original_price'],
                    'guest_capacity' => $def['guest_capacity'],
                    'wedding_style' => $def['wedding_style'],
                    'featured' => $def['featured'],
                    'status' => 'active',
                ]
            );

            $desiredServiceIds = [];
            foreach ($def['items'] as $idx => $itemDef) {
                $svc = $servicesBySlug[$itemDef['slug']] ?? null;
                if (! $svc) {
                    continue;
                }
                $desiredServiceIds[] = $svc->id;
                PackageItem::updateOrCreate(
                    ['package_id' => $package->id, 'service_id' => $svc->id],
                    [
                        'quantity' => 1,
                        'is_optional' => false,
                        'notes' => $itemDef['notes'] ?? null,
                        'sort_order' => $idx + 1,
                    ]
                );
            }

            $package->items()->whereNotIn('service_id', $desiredServiceIds)->delete();
            $packageCount++;
        }

        return [
            'vendor' => $vendor->name . ' (' . $vendor->id . ')',
            'active_services' => $activeServiceCount,
            'component_services' => $componentCount,
            'packages' => $packageCount,
            'uploaded_assets' => count($assetUrls),
            'cleanup' => $cleanupStats,
        ];
    }

    /**
     * Menghapus hanya review seeder sintetis yang masih mereferensikan nama vendor/produk dummy lama
     * dan terikat booking tanpa pembayaran sungguhan.
     *
     * @param  iterable<int, Review>  $reviews
     */
    private static function deleteSyntheticDummyReviews(iterable $reviews): int
    {
        $deleted = 0;
        foreach ($reviews as $review) {
            $comment = (string) $review->comment;
            $looksDummy = str_contains($comment, 'UD Waluyo')
                || str_contains($comment, 'Gorontalo')
                || str_contains($comment, 'Paket Hemat Bima');

            if (! $looksDummy) {
                continue;
            }

            $booking = $review->booking_id ? Booking::find($review->booking_id) : null;
            $hasPayments = $booking ? $booking->payments()->exists() : false;
            $hasItems = $booking ? $booking->items()->exists() : false;

            $review->delete();
            if ($booking && ! $hasPayments && ! $hasItems) {
                $booking->delete();
            }
            $deleted++;
        }

        return $deleted;
    }
}
