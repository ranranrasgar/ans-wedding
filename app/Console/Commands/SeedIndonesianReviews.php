<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Review;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Mengisi ulasan & rating bintang realistis berbahasa Indonesia untuk seluruh layanan & paket
 * agar calon pengantin memperoleh referensi sosial yang meyakinkan di setiap halaman katalog.
 */
class SeedIndonesianReviews extends Command
{
    protected $signature = 'reviews:seed-indonesian {--min=120 : Jumlah minimal total ulasan published yang tersedia}';

    protected $description = 'Buat ulasan & rating bintang realistis dalam bahasa Indonesia untuk semua layanan dan paket';

    /** @var list<string> */
    private const REVIEWER_NAMES = [
        'Sari & Dimas', 'Aulia & Rizky', 'Nadia Kusuma', 'Bagas & Laras', 'Putri & Raka',
        'Dina Kartika', 'Fajar & Tari', 'Citra Lestari', 'Hendra & Melati', 'Reza Firmansyah',
        'Intan & Yoga', 'Bima & Maya', 'Rina Puspitasari', 'Adit & Nisa', 'Dewi Anggraini',
        'Bayu & Ratna', 'Sinta Maharani', 'Farhan & Dila', 'Yuni & Kevin', 'Gita Permatasari',
        'Rendi & Tiara', 'Vina Oktaviani', 'Arif & Sekar', 'Mega Wulandari', 'Ilham & Nadia',
        'Novi & Deni', 'Lestari Putri', 'Galih & Wulan', 'Kartika Sari', 'Taufik & Ririn',
        'Anisa Rahmawati', 'Damar & Elsa', 'Fitri & Agung', 'Bella Kusumawati', 'Rizki & Hana',
        'Mawar & Wahyu', 'Silvia Permata', 'Andi & Kiki', 'Desi Ratnasari', 'Prabu & Amanda',
        'Rania & Fikri', 'Shinta Pratiwi', 'Naufal & Alma', 'Tia Nurhayati', 'Budi & Widya',
        'Ayu & Gilang', 'Karina Safitri', 'Yoga & Sarah', 'Puspita Dewi', 'Rama & Nadia',
    ];

    /** @var array<string, list<string>> */
    private const CATEGORY_COMMENTS = [
        'catering' => [
            'Hidangan dari :product (:vendor) benar-benar memuaskan! Menu prasmanannya masih hangat sampai akhir acara, bumbunya pas dan tamu keluarga banyak yang memuji.',
            'Puas sekali memilih :product untuk resepsi kami di :city. Penyajiannya higienis, pramusaji sangat cekatan merapikan piring, dan porsinya melimpah.',
            'Rasa masakan dari :vendor lewat :product juaranya! Dari hidangan pembuka sampai dessert semuanya habis ludes disukai tamu.',
            'Koordinasi tim :vendor saat test food hingga hari-H sangat rapi. :product hadir tepat waktu dengan tampilan meja saji yang mewah.',
            'Banyak kerabat yang bertanya nama vendor catering setelah acara selesai. :product benar-benar jadi bintang di resepsi kami!',
            'Pelayanan :vendor sangat ramah dan profesional. Porsi :product aman sampai tamu gelombang terakhir tanpa kekurangan sama sekali.',
        ],
        'dekorasi' => [
            'Pelaminan :product hasil garapan :vendor bikin semua tamu terpesona! Bunganya segar dan pencahayaan hangatnya cantik sekali di kamera.',
            'Impian konsep pernikahan elegan terwujud berkat :product dari :vendor. Detail penataan dari area welcome sampai pelaminan rapi sekali.',
            'Loading tim :vendor tepat waktu sebelum subuh dan hasil :product jauh lebih megah daripada mock-up desainnya. Sangat direkomendasikan di :city!',
            'Kombinasi warna bunga dan tata ruang pada :product sangat serasi dengan gedung kami. Terima kasih :vendor sudah mewujudkan mimpi kami.',
            'Foto pre-show dan saat resepsi terlihat super estetik karena sentuhan artistik tim :vendor pada :product.',
            'Harga sebanding banget dengan kualitas material dan kerapian tim :vendor. :product tidak terlihat pasaran sama sekali.',
        ],
        'make-up' => [
            'Hasil riasan dari :product (:vendor) super flawless, ringan di wajah, dan tahan lama dari pagi akad hingga selesai resepsi sore!',
            'Make up dan tata hijab dari :product bikin pangling tapi tetap terlihat natural seperti diri sendiri. Sangat nyaman dan tidak crack.',
            'Tim MUA :vendor sangat sabar, detail, dan mengutamakan kebersihan alat. :product membuat kami tampil percaya diri penuh di pelaminan.',
            'Riasan ibu dan besan serta pengantin sama-sama anggun dan serasi berkat :product. Semua hasil jepretan closeup terlihat mulus!',
            'Sudah survey banyak MUA di :city dan akhirnya mantap pilih :product dari :vendor. Hasilnya benar-benar sekelas editorial majalah.',
            'Touch up cepat saat ganti busana dan hasilnya tetap fresh seharian. Terima kasih banyak tim :vendor untuk :product terbaiknya!',
        ],
        'dokumentasi' => [
            'Hasil foto dan video cinematic dari :product (:vendor) bikin kami terharu tiap kali menonton ulang! Semua momen penting terekam sempurna.',
            'Fotografer dari :vendor sangat ramah dan jago mengarahkan gaya supaya kami yang kaku tetap terlihat natural. :product sangat worth it!',
            'Editing warna dari :product konsisten lembut dan elegan. File preview sudah dikirim cepat beberapa hari setelah acara di :city.',
            'Crew :vendor gesit sekali menangkap ekspresi tawa dan haru keluarga tanpa mengganggu jalannya prosesi akad maupun resepsi.',
            'Kualitas cetakan album dan video highlight :product rapi banget, resolusi tajam dan pengemasannya eksklusif.',
            'Sangat senang mempercayakan kenangan sekali seumur hidup pada :product dari :vendor. Tidak ada satu pun momen penting yang terlewat.',
        ],
        'hiburan' => [
            'Suasana resepsi jadi hidup, hangat, dan syahdu berkat penampilan :product dari :vendor. Semua tamu ikut bernyanyi dan betah sampai selesai.',
            'Audio sangat jernih tanpa suara dengung dan pilihan lagunya bisa request sesuai selera kami. :product terbaik di :city!',
            'Pembawaan acara dan musik pengiring pada :product terasa sangat berkelas dan pas mengikuti alur rundown pernikahan kami.',
            'Tim :vendor komunikatif saat technical meeting dan sukses menghibur tamu lintas usia lewat :product. Bintang lima penuh!',
            'Transisi antar lagu saat prosesi kirab hingga sesi ramah tamah diatur sangat apik oleh tim :vendor dalam :product.',
            'Banyak keluarga memuji suara vokal dan aransemen akustik :product yang bikin suasana makan bersama terasa seperti konser privat.',
        ],
    ];

    /** @var list<string> */
    private const PACKAGE_COMMENTS = [
        'Memilih :product dari :vendor keputusan terbaik selama persiapan nikah! Semua vendor terkoordinasi mulus tanpa bikin kami panik.',
        'Paket :product sangat lengkap dan transparan rinciannya. Tim :vendor mendampingi dari H-30 hingga hari-H di :city dengan luar biasa rapi.',
        'Hemat waktu, tenaga, dan anggaran berkat :product. Orang tua dan keluarga besar sangat puas dari prosesi akad sampai resepsi malam.',
        'Kualitas seluruh komponen dalam :product melampaui ekspektasi kami. Terima kasih :vendor sudah menghadirkan hari spesial yang berkesan!',
        'Awalnya ragu cari paket lengkap online, ternyata layanan :vendor lewat :product super amanah, responsif, dan tepat janji.',
        'Dari dekorasi, riasan, hingga dokumentasi di dalam :product semuanya kompak bekerja sama. Acara berjalan lancar dan sangat berkesan.',
    ];

    /** @var list<string> */
    private const DEFAULT_COMMENTS = [
        'Pelayanan :vendor pada :product sangat profesional, tepat waktu, dan penuh perhatian terhadap detail acara kami di :city.',
        'Sangat merekomendasikan :product bagi calon pengantin yang menginginkan hasil premium tanpa drama menjelang hari-H.',
        'Respon admin :vendor cepat dan ramah sejak konsultasi pertama. Kualitas :product benar-benar sesuai harapan kami.',
        'Pengalaman memesan :product sangat menyenangkan. Tim di lapangan cekatan dan hasilnya mendapat banyak pujian dari tamu.',
    ];

    /** @var list<int> */
    private const RATING_WEIGHTS = [5, 5, 5, 5, 5, 5, 5, 4, 4, 4];

    public function handle(): int
    {
        $minTotal = max(1, (int) $this->option('min'));
        $customers = $this->ensureReviewers();

        $packages = Package::with(['vendor', 'category'])
            ->where('status', 'active')
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'))
            ->get();

        $services = Service::with(['vendor', 'category'])
            ->where('status', 'active')
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'))
            ->get();

        if ($packages->isEmpty() && $services->isEmpty()) {
            $this->warn('Tidak ada paket atau layanan aktif untuk diberi ulasan.');

            return self::SUCCESS;
        }

        $created = 0;
        $touchedVendors = [];
        $touchedPackages = [];

        foreach ($packages as $package) {
            $existing = Review::where('package_id', $package->id)->where('status', 'published')->count();
            $needed = $existing > 0 ? 0 : rand(1, 2);
            for ($i = 0; $i < $needed; $i++) {
                $this->createReviewRecord($customers->random(), $package->vendor, $package, null);
                $touchedVendors[$package->vendor_id] = true;
                $touchedPackages[$package->id] = true;
                $created++;
            }
        }

        foreach ($services as $service) {
            $existing = Review::where('service_id', $service->id)->where('status', 'published')->count();
            if ($existing > 0) {
                continue;
            }

            $this->createReviewRecord($customers->random(), $service->vendor, null, $service);
            $touchedVendors[$service->vendor_id] = true;
            $created++;
        }

        $totalPublished = Review::where('status', 'published')->count();
        $targets = $services->map(fn ($s) => ['package' => null, 'service' => $s])
            ->merge($packages->map(fn ($p) => ['package' => $p, 'service' => null]))
            ->values();

        $idx = 0;
        while ($totalPublished < $minTotal && $targets->isNotEmpty()) {
            $target = $targets[$idx % $targets->count()];
            $package = $target['package'];
            $service = $target['service'];
            $vendor = $package?->vendor ?? $service->vendor;

            $this->createReviewRecord($customers->random(), $vendor, $package, $service);
            $touchedVendors[$vendor->id] = true;
            if ($package) {
                $touchedPackages[$package->id] = true;
            }

            $created++;
            $totalPublished++;
            $idx++;
        }

        foreach (array_keys($touchedVendors) as $vendorId) {
            Review::refreshAggregates($vendorId, null);
        }
        foreach (array_keys($touchedPackages) as $packageId) {
            $pkg = Package::find($packageId);
            if ($pkg) {
                Review::refreshAggregates($pkg->vendor_id, $pkg->id);
            }
        }

        $this->info("Berhasil menambahkan {$created} ulasan baru (total published sekarang: {$totalPublished} ulasan).");

        return self::SUCCESS;
    }

    /** @return \Illuminate\Support\Collection<int, array{user: User, profile: WeddingProfile}> */
    private function ensureReviewers()
    {
        $role = Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']);
        $password = Hash::make('AnsWeddingReview!2026');
        $pool = collect();

        foreach (self::REVIEWER_NAMES as $i => $name) {
            $email = sprintf('ulasan.%02d@answedding.test', $i + 1);
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'full_name' => $name,
                    'password' => $password,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $user->roles()->syncWithoutDetaching([$role->id]);

            $parts = preg_split('/\s*&\s*/', $name) ?: [$name];
            $profile = WeddingProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'bride_name' => $parts[0] ?? $name,
                    'groom_name' => $parts[1] ?? 'Pasangan',
                    'wedding_date' => now()->subDays(rand(10, 200))->toDateString(),
                ]
            );

            $pool->push(['user' => $user, 'profile' => $profile]);
        }

        return $pool;
    }

    /** @param array{user: User, profile: WeddingProfile} $reviewer */
    private function createReviewRecord(array $reviewer, Vendor $vendor, ?Package $package, ?Service $service): void
    {
        $createdAt = now()->subDays(rand(2, 180))->subHours(rand(1, 20));
        $weddingDate = (clone $createdAt)->subDays(rand(1, 14));
        $amount = (int) ($package?->base_price ?? $service?->price ?? 5_000_000);
        $dp = (int) round($amount * 0.3);

        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $reviewer['user']->id,
            'wedding_profile_id' => $reviewer['profile']->id,
            'vendor_id' => $vendor->id,
            'package_id' => $package?->id,
            'wedding_date' => $weddingDate->toDateString(),
            'subtotal' => $amount,
            'total_amount' => $amount,
            'dp_amount' => $dp,
            'paid_amount' => $amount,
            'remaining_amount' => 0,
            'status' => 'completed',
            'payment_status' => 'paid',
            'completed_at' => $weddingDate->copy()->addDay(),
        ]);

        $rating = self::RATING_WEIGHTS[array_rand(self::RATING_WEIGHTS)];
        $productName = $package?->name ?? $service?->name ?? 'Layanan Pernikahan';
        $categorySlug = $package?->category?->slug ?? $service?->category?->slug ?? '';

        if ($package) {
            $templates = self::PACKAGE_COMMENTS;
        } else {
            $templates = self::CATEGORY_COMMENTS[$categorySlug] ?? self::DEFAULT_COMMENTS;
        }

        $comment = strtr($templates[array_rand($templates)], [
            ':product' => $productName,
            ':vendor' => $vendor->name,
            ':city' => $vendor->city ?: 'Indonesia',
        ]);

        $review = Review::create([
            'user_id' => $reviewer['user']->id,
            'booking_id' => $booking->id,
            'vendor_id' => $vendor->id,
            'package_id' => $package?->id,
            'service_id' => $service?->id,
            'rating' => $rating,
            'title' => $rating === 5 ? 'Sangat Memuaskan & Direkomendasikan' : 'Layanan Bagus & Profesional',
            'comment' => $comment,
            'is_verified' => true,
            'status' => 'published',
        ]);

        Review::whereKey($review->id)->update([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
