<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Nilai bawaan serta formatter konten & teks halaman publik/statis yang dapat dikustomisasi
 * langsung oleh Admin melalui Pengaturan -> Konten & Halaman Statis.
 */
class SiteContent
{
    public const DEFAULT_TERMS_BODY = <<<'TXT'
## 1. Tentang Layanan
:site_name adalah platform yang mempertemukan customer dengan vendor pernikahan. Customer dapat memilih paket siap pakai atau menyusun pernikahan sendiri dari layanan beberapa vendor, lalu memesan dan membayar melalui platform. Layanan di hari acara dilaksanakan oleh vendor yang dipesan.

## 2. Akun
- Anda wajib memberikan data yang benar dan menjaga kerahasiaan kata sandi. Aktivitas di akun Anda menjadi tanggung jawab Anda.
- Satu akun dapat berperan sebagai customer, vendor, atau keduanya sesuai pendaftaran.
- Kami dapat menangguhkan atau memblokir akun yang memberikan data palsu, menyalahgunakan platform, atau melanggar syarat ini.

## 3. Pemesanan
- Pemesanan dibuat untuk tanggal pernikahan tertentu. Fitur cek ketersediaan membantu, tetapi kepastian jadwal baru berlaku setelah pembayaran DP diterima.
- Satu pemesanan berlaku untuk satu vendor. Jika Anda memilih layanan dari beberapa vendor, sistem membuat pemesanan terpisah untuk masing-masing vendor.
- Harga yang tampil adalah harga yang ditetapkan vendor. Penyesuaian di luar layanan yang dipesan disepakati langsung dengan vendor.

## 4. Pembayaran
- Pembayaran diproses oleh Midtrans sebagai penyedia layanan pembayaran. Metode yang tersedia mengikuti yang ditampilkan di halaman pembayaran.
- Pemesanan terkonfirmasi setelah uang muka (DP) sebesar :dp_percent% dari total diterima. Tautan pembayaran berlaku 24 jam; setelah itu Anda dapat membuat tautan baru dari halaman pemesanan.
- Sisa tagihan dilunasi sebelum hari acara sesuai jadwal yang tertera di halaman pemesanan.

## 5. Pembatalan dan Pengembalian Dana
- Permintaan pembatalan diajukan kepada kami melalui kontak di bawah dengan menyebutkan nomor pemesanan.
- Besar pengembalian dana bergantung pada jarak waktu ke tanggal acara dan biaya yang sudah dikeluarkan vendor, dan diputuskan bersama vendor. Status pemesanan akan berubah menjadi Dibatalkan atau Dikembalikan.
- Jika vendor membatalkan layanan, Anda berhak atas pengembalian penuh atas pembayaran untuk layanan tersebut.

## 6. Ketentuan untuk Vendor
- Vendor wajib menampilkan informasi layanan, harga, foto, dan portofolio yang benar serta miliknya sendiri.
- Vendor wajib menjaga kalender ketersediaan tetap mutakhir dan melaksanakan layanan sesuai pemesanan yang telah dibayar.
- Kami dapat memverifikasi, menonaktifkan, atau menangguhkan vendor yang tidak memenuhi ketentuan.

## 7. Ulasan
Ulasan hanya dapat ditulis oleh customer untuk pemesanan yang telah selesai, satu ulasan per pemesanan. Ulasan harus jujur dan tidak memuat kata-kata kasar, data pribadi orang lain, atau promosi. Kami dapat menyembunyikan ulasan yang melanggar.

## 8. Konten
Merek, logo, dan tampilan platform adalah milik :site_name. Foto dan konten yang diunggah vendor tetap milik vendor; dengan mengunggahnya, vendor mengizinkan kami menampilkannya di platform untuk keperluan promosi layanannya.

## 9. Batasan Tanggung Jawab
Kami berupaya menjaga platform tetap berjalan dan informasi tetap akurat, namun pelaksanaan layanan pernikahan adalah tanggung jawab vendor. Kami membantu penyelesaian bila terjadi perselisihan antara customer dan vendor.

## 10. Perubahan dan Hukum yang Berlaku
Syarat ini dapat diperbarui sewaktu-waktu; tanggal pembaruan tercantum di atas. Syarat ini tunduk pada hukum Republik Indonesia.
TXT;

    public const DEFAULT_PRIVACY_BODY = <<<'TXT'
## 1. Data yang Kami Kumpulkan
- **Akun:** nama lengkap, email, nomor telepon, dan kata sandi (disimpan dalam bentuk terenkripsi satu arah, tidak dapat dibaca oleh siapa pun).
- **Profil pernikahan:** nama mempelai, tanggal dan lokasi acara, perkiraan jumlah tamu, anggaran, serta checklist persiapan yang Anda buat.
- **Pemesanan dan pembayaran:** layanan yang dipesan, jumlah tagihan, dan status pembayaran. Data kartu atau rekening Anda diproses langsung oleh Midtrans; kami tidak menyimpan nomor kartu.
- **Ulasan** yang Anda tulis, beserta nama Anda yang ditampilkan bersama ulasan.
- **Data vendor:** nama usaha, kontak, alamat, layanan, foto, dan portofolio.
- **Data teknis:** cookie sesi untuk menjaga Anda tetap masuk, serta alamat IP dan jenis peramban yang tercatat saat Anda menggunakan platform.

## 2. Penggunaan Data
- Menjalankan akun, pemesanan, pembayaran, dan checklist Anda.
- Menghubungkan Anda dengan vendor yang Anda pesan.
- Mengirim informasi terkait pemesanan, seperti konfirmasi dan pengingat pembayaran.
- Menjaga keamanan platform dan mencegah penyalahgunaan.

## 3. Pembagian Data
- **Vendor yang Anda pesan** menerima nama, kontak, dan detail acara yang diperlukan untuk melaksanakan layanan.
- **Midtrans** menerima data yang diperlukan untuk memproses pembayaran.
- Pihak berwenang, bila diwajibkan oleh hukum.
Kami tidak menjual data pribadi Anda kepada pihak mana pun.

## 4. Penyimpanan dan Keamanan
Data disimpan selama akun Anda aktif dan selama diperlukan untuk kewajiban hukum, misalnya catatan transaksi. Akses ke data dibatasi sesuai peran (customer, vendor, admin), dan koneksi ke platform dienkripsi.

## 5. Hak Anda
- Melihat dan memperbarui data akun Anda melalui halaman Profil.
- Menghapus akun Anda melalui halaman Profil. Catatan transaksi yang wajib disimpan menurut hukum dapat tetap kami simpan.
- Meminta salinan data atau mengajukan keberatan atas pemrosesan data melalui kontak di bawah.

## 6. Perubahan Kebijakan
Kebijakan ini dapat diperbarui sewaktu-waktu; tanggal pembaruan tercantum di atas.
TXT;

    /** @var array<string, string|null> */
    public const DEFAULTS = [
        'site_hero_image' => null,
        'site_logo_url' => null,
        'nav_cta_text' => 'Mulai Merencanakan',
        'footer_copyright' => '© :year :site_name. :site_tagline',

        // Beranda - Hero
        'home_hero_title' => 'Rencanakan Pernikahan Impianmu',
        'home_hero_subtitle' => 'Temukan vendor terpercaya dan kelola perjalanan menuju hari spesialmu dengan keanggunan dan presisi.',
        'home_hero_cta_primary' => 'Mulai Perjalanan Anda',
        'home_hero_cta_secondary' => 'Bangun Pernikahanmu',
        'home_hero_badge_title' => 'Vendor Terkurasi',
        'home_hero_badge_text' => 'Hanya vendor terbaik untuk memastikan hari spesial Anda sempurna.',

        // Beranda - Bagian Konten
        'home_packages_title' => 'Pilihan Untuk Hari Spesialmu',
        'home_packages_subtitle' => 'Kurasi paket pernikahan eksklusif kami, dirancang untuk menghadirkan momen tak terlupakan dengan sentuhan kemewahan modern.',
        'home_categories_title' => 'Jelajahi Layanan Pernikahan',
        'home_categories_subtitle' => 'Pilih kebutuhan satu per satu dari vendor terpercaya, lalu rangkai menjadi pernikahan versimu.',
        'home_vendors_title' => 'Vendor Pilihan',
        'home_vendors_subtitle' => 'Vendor terverifikasi dengan penilaian terbaik dari pasangan sebelumnya.',
        'home_portfolios_title' => 'Pernikahan Nyata, Cerita Nyata',
        'home_portfolios_subtitle' => 'Hasil karya vendor kami di hari bahagia para pasangan.',

        // Beranda - Cara Kerja & CTA Bawah
        'home_how_title' => 'Cara Kerja :site_name',
        'home_step_1_title' => 'Jelajahi',
        'home_step_1_desc' => 'Cari paket dan vendor yang sesuai.',
        'home_step_2_title' => 'Sesuaikan',
        'home_step_2_desc' => 'Atur kebutuhan sesuai budget.',
        'home_step_3_title' => 'Pesan',
        'home_step_3_desc' => 'Pilih tanggal dan lakukan booking.',
        'home_step_4_title' => 'Rayakan',
        'home_step_4_desc' => 'Nikmati hari spesialmu.',
        'home_cta_title' => 'Selamanya dimulai dengan sebuah rencana.',
        'home_cta_subtitle' => 'Mari wujudkan visi pernikahan Anda menjadi kenyataan yang tak terlupakan bersama kami.',
        'home_cta_button' => 'Pesan Konsultasi Gratis',

        // Halaman Katalog Statis
        'packages_page_title' => 'Eksplorasi Paket Pernikahan',
        'packages_page_subtitle' => 'Menampilkan :total paket yang sesuai dengan pilihan Anda.',
        'vendors_page_title' => 'Vendor Pernikahan',
        'vendors_page_subtitle' => 'Menampilkan :total vendor mitra :site_name.',
        'portfolio_page_kicker' => 'Kisah Cinta Nyata',
        'portfolio_page_title' => 'Momen Abadi dalam Lensa Editorial',
        'portfolio_page_subtitle' => 'Jelajahi pernikahan nyata yang diwujudkan para vendor mitra kami.',
        'inspiration_page_title' => 'Inspirasi',
        'inspiration_page_subtitle' => 'Foto dari pernikahan nyata yang ditangani vendor mitra kami. Klik foto untuk melihat cerita lengkap dan vendor yang terlibat.',

        // Halaman Statis Legal
        'legal_terms_title' => 'Syarat & Ketentuan',
        'legal_terms_updated' => '12 Desember 2026',
        'legal_terms_intro' => 'Syarat ini mengatur penggunaan platform :site_name oleh calon pengantin (customer) dan vendor mitra. Dengan membuat akun atau melakukan pemesanan, Anda dianggap telah membaca dan menyetujuinya.',
        'legal_terms_body' => self::DEFAULT_TERMS_BODY,

        'legal_privacy_title' => 'Kebijakan Privasi',
        'legal_privacy_updated' => '12 Desember 2026',
        'legal_privacy_intro' => 'Kebijakan ini menjelaskan data apa yang dikumpulkan :site_name, untuk apa digunakan, dan hak Anda atas data tersebut, sejalan dengan Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.',
        'legal_privacy_body' => self::DEFAULT_PRIVACY_BODY,
    ];

    /**
     * Mengambil teks pengaturan + menyisipkan placeholder seperti :site_name, :total, :year, :dp_percent.
     *
     * @param  array<string, string|int>  $replace
     */
    public static function text(string $key, array $replace = []): string
    {
        $site = Setting::allValues();
        $raw = (string) (($site[$key] ?? null) !== null && ($site[$key] ?? '') !== ''
            ? $site[$key]
            : (self::DEFAULTS[$key] ?? ''));

        $replacements = array_merge([
            ':site_name' => (string) ($site['site_name'] ?? 'Ans Wedding'),
            '{site_name}' => (string) ($site['site_name'] ?? 'Ans Wedding'),
            ':site_tagline' => (string) ($site['site_tagline'] ?? ''),
            '{site_tagline}' => (string) ($site['site_tagline'] ?? ''),
            ':year' => (string) now()->year,
            '{year}' => (string) now()->year,
        ], $replace);

        return strtr($raw, $replacements);
    }

    /**
     * Merender teks halaman legal (`## Subjudul` & `- daftar butir` & `**tebal**`) menjadi HTML aman tanpa raw XSS.
     */
    public static function renderLegalHtml(string $key, int $dpPercent = 30): string
    {
        $raw = self::text($key, [
            ':dp_percent' => (string) $dpPercent,
            '{dp_percent}' => (string) $dpPercent,
        ]);

        $lines = preg_split("/\r\n|\n|\r/", $raw) ?: [];
        $html = '';
        $inSection = false;
        $inList = false;

        $closeList = function () use (&$html, &$inList): void {
            if ($inList) {
                $html .= "</ul>\n";
                $inList = false;
            }
        };

        $formatInline = function (string $text): string {
            $escaped = e($text);

            return (string) preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $escaped);
        };

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                $closeList();
                continue;
            }

            if (str_starts_with($trimmed, '## ')) {
                $closeList();
                if ($inSection) {
                    $html .= "</section>\n";
                }
                $inSection = true;
                $heading = substr($trimmed, 3);
                $html .= "<section>\n<h2>" . $formatInline($heading) . "</h2>\n";
                continue;
            }

            if (! $inSection) {
                $inSection = true;
                $html .= "<section>\n";
            }

            if (str_starts_with($trimmed, '- ') || str_starts_with($trimmed, '* ')) {
                if (! $inList) {
                    $html .= "<ul>\n";
                    $inList = true;
                }
                $html .= '<li>' . $formatInline(substr($trimmed, 2)) . "</li>\n";
                continue;
            }

            $closeList();
            $html .= '<p>' . $formatInline($trimmed) . "</p>\n";
        }

        $closeList();
        if ($inSection) {
            $html .= "</section>\n";
        }

        return $html;
    }
}
