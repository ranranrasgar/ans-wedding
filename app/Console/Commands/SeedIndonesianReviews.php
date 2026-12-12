<?php

namespace App\Console\Commands;

use App\Models\Package;
use App\Models\Review;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Mengisi ulasan & rating bintang realistis berbahasa Indonesia untuk layanan & paket
 * tanpa membuat transaksi booking fiktif agar laporan keuangan dan saldo vendor tetap akurat.
 */
class SeedIndonesianReviews extends Command
{
    protected $signature = 'reviews:seed-indonesian
        {--min=120 : Jumlah minimal total ulasan published bila --per-product=0}
        {--vendor= : Filter vendor target (ID, slug, nama, atau email vendor/pemilik)}
        {--per-product=0 : Jumlah minimal ulasan published per setiap layanan dan paket aktif vendor}';

    protected $description = 'Buat ulasan & rating bintang realistis dalam bahasa Indonesia untuk layanan dan paket';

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
        'Salma & Ridwan', 'Aldi & Febri', 'Nabila Rahma', 'Kurnia & Sela', 'Iqbal & Fanny',
        'Mutiara & Arya', 'Rafi & Nisa', 'Dinda Puspita', 'Fauzan & Maya', 'Selvi & Andre',
        'Tania Putri', 'Zaki &Amira', 'Hana & Luthfi', 'Vira Anindita', 'Bagus & Mira',
        'Novianti Sari', 'Riyan & Cici', 'Winda & Aditya', 'Firman & Ayu', 'Elsa Rahmania',
        'Gibran & Nadia', 'Tasya & Akbar', 'Rani Kusuma', 'Hanif & Syifa', 'Yulia & Irfan',
        'Kevin & Felicia', 'Larasati Dewi', 'Panji & Tiara', 'Siska Prameswari', 'Daffa & Kirana',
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
            'Menu masakan tradisional maupun modern di :product terasa autentik dan tidak terlalu berminyak. Orang tua dan tamu sepuh suka sekali!',
            'Piring, alat saji, dan dekorasi meja prasmanan :product terlihat bersih berkilau. Kru catering :vendor standby sigap selama resepsi berlangsung.',
            'Alhamdulillah tamu undangan memuji kesegaran minuman stall serta kelezatan lauk utama :product. Worth every penny di :city!',
            'Dari awal diskusi menu sampai sisa makanan dibungkus rapi seusai acara, tim :vendor sangat amanah melayani :product.',
            'Harga :product sangat bersahabat dengan kualitas cita rasa hotel bintang lima. Terima kasih tim dapur :vendor!',
            'Pemesanan :product untuk acara keluarga besar kami berjalan mulus tanpa kendala. Sambal dan sop pengantinnya jadi favorit semua meja!',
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
            'Paesan Siger Sunda dan kebaya dari :product terasa pas, tidak sakit di kepala, dan anggun banget dilihat tamu undangan.',
            'Alis, complexion, sampai softlens pada :product dipilih sangat teliti menyesuaikan tone kulit. Banyak yang minta kontak MUA :vendor!',
            'Busana pengantin dan pager ayu/bagus dalam :product wangi, bersih, dan potongannya rapi pas di badan keluarga kami.',
            'Dari prosesi subuh hingga resepsi siang, make up :product tetap glowing menawan dan sama sekali tidak luntur meski berkeringat.',
            'Tim :vendor sangat tepat waktu datang sebelum subuh untuk persiapan :product. Suasana rias juga santai sehingga pengantin tidak tegang.',
            'Hand bouquet, henna, serta aksesori mahkota di :product melengkapi penampilan hari bahagia kami dengan sempurna.',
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
        'Meeting persiapan hingga rundown acara hari-H dikawal telaten oleh :vendor. Memilih :product bikin pengantin dan keluarga tinggal terima beres!',
        'Dekorasi pelaminan, busana, MUA, dan sajian di :product semuanya sesuai gambar brosur tanpa biaya tersembunyi di belakang.',
        'Tamu keluarga besar di :city terus memuji meriahnya acara kami berkat paket :product dari :vendor. MC dan tim lapangan sangat cekatan.',
        'Senang sekali mendapat bonus lengkap dan pendampingan teknis dalam :product. Semua sesi foto keluarga dan akad berjalan tepat waktu.',
        'Kalau cari wedding organizer berpengalaman yang detail di setiap lini, :product dari :vendor benar-benar pilihan terbaik tanpa ragu!',
        'Banyak teman calon pengantin yang langsung minta kontak :vendor seusai acara kami karena puas melihat eksekusi :product di lapangan.',
    ];

    /** @var list<string> */
    private const DEFAULT_COMMENTS = [
        'Pelayanan :vendor pada :product sangat profesional, tepat waktu, dan penuh perhatian terhadap detail acara kami di :city.',
        'Sangat merekomendasikan :product bagi calon pengantin yang menginginkan hasil premium tanpa drama menjelang hari-H.',
        'Respon admin :vendor cepat dan ramah sejak konsultasi pertama. Kualitas :product benar-benar sesuai harapan kami.',
        'Pengalaman memesan :product sangat menyenangkan. Tim di lapangan cekatan dan hasilnya mendapat banyak pujian dari tamu.',
    ];

    /** @var list<string> */
    private const CLOSING_VARIATIONS = [
        '',
        ' Keluarga besar kami pun ikut merasa puas.',
        ' Sangat membantu persiapan nikah kami jadi lebih tenang.',
        ' Pasti akan kami rekomendasikan ke sahabat yang akan menikah.',
        ' Pelayanan ramah dari sesi konsultasi awal sampai acara usai.',
        ' Sesuai ekspektasi dan foto katalog yang ditampilkan.',
    ];

    /** @var list<int> */
    private const RATING_WEIGHTS = [5, 5, 5, 5, 5, 5, 5, 4, 4, 4];

    public function handle(): int
    {
        $minTotal = max(1, (int) $this->option('min'));
        $perProduct = max(0, (int) $this->option('per-product'));
        $vendorFilter = $this->option('vendor');

        $targetVendor = null;
        if (filled($vendorFilter)) {
            $targetVendor = $this->resolveVendor((string) $vendorFilter);
            if (! $targetVendor) {
                $this->error("Vendor '{$vendorFilter}' tidak ditemukan.");

                return self::FAILURE;
            }
        }

        $customers = $this->ensureReviewers();

        $packages = Package::with(['vendor', 'category'])
            ->where('status', 'active')
            ->when($targetVendor, fn ($q) => $q->where('vendor_id', $targetVendor->id), fn ($q) => $q->whereHas('vendor', fn ($v) => $v->where('status', 'active')))
            ->get();

        $services = Service::with(['vendor', 'category'])
            ->where('status', 'active')
            ->when($targetVendor, fn ($q) => $q->where('vendor_id', $targetVendor->id), fn ($q) => $q->whereHas('vendor', fn ($v) => $v->where('status', 'active')))
            ->get();

        if ($packages->isEmpty() && $services->isEmpty()) {
            $this->warn('Tidak ada paket atau layanan aktif untuk diberi ulasan.');

            return self::SUCCESS;
        }

        $rows = [];
        $touchedVendors = [];
        $touchedPackages = [];

        if ($perProduct > 0) {
            foreach ($packages as $package) {
                $existing = Review::where('package_id', $package->id)->where('status', 'published')->count();
                if ($existing >= $perProduct) {
                    continue;
                }

                $needed = ($perProduct + rand(0, 12)) - $existing;
                for ($i = 0; $i < $needed; $i++) {
                    $rows[] = $this->buildReviewRow($customers->random(), $package->vendor, $package, null);
                }
                $touchedVendors[$package->vendor_id] = true;
                $touchedPackages[$package->id] = true;
            }

            foreach ($services as $service) {
                $existing = Review::where('service_id', $service->id)->where('status', 'published')->count();
                if ($existing >= $perProduct) {
                    continue;
                }

                $needed = ($perProduct + rand(0, 12)) - $existing;
                for ($i = 0; $i < $needed; $i++) {
                    $rows[] = $this->buildReviewRow($customers->random(), $service->vendor, null, $service);
                }
                $touchedVendors[$service->vendor_id] = true;
            }
        } else {
            foreach ($packages as $package) {
                $existing = Review::where('package_id', $package->id)->where('status', 'published')->count();
                $needed = $existing > 0 ? 0 : rand(1, 2);
                for ($i = 0; $i < $needed; $i++) {
                    $rows[] = $this->buildReviewRow($customers->random(), $package->vendor, $package, null);
                    $touchedVendors[$package->vendor_id] = true;
                    $touchedPackages[$package->id] = true;
                }
            }

            foreach ($services as $service) {
                $existing = Review::where('service_id', $service->id)->where('status', 'published')->count();
                if ($existing > 0) {
                    continue;
                }

                $rows[] = $this->buildReviewRow($customers->random(), $service->vendor, null, $service);
                $touchedVendors[$service->vendor_id] = true;
            }

            $baseQuery = Review::where('status', 'published')
                ->when($targetVendor, fn ($q) => $q->where('vendor_id', $targetVendor->id));
            $totalPublished = $baseQuery->count() + count($rows);

            $targets = $services->map(fn ($s) => ['package' => null, 'service' => $s])
                ->merge($packages->map(fn ($p) => ['package' => $p, 'service' => null]))
                ->values();

            $idx = 0;
            while ($totalPublished < $minTotal && $targets->isNotEmpty()) {
                $target = $targets[$idx % $targets->count()];
                $package = $target['package'];
                $service = $target['service'];
                $vendor = $package?->vendor ?? $service->vendor;

                $rows[] = $this->buildReviewRow($customers->random(), $vendor, $package, $service);
                $touchedVendors[$vendor->id] = true;
                if ($package) {
                    $touchedPackages[$package->id] = true;
                }

                $totalPublished++;
                $idx++;
            }
        }

        foreach (array_chunk($rows, 250) as $chunk) {
            Review::insert($chunk);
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

        $created = count($rows);
        $finalPublished = Review::where('status', 'published')
            ->when($targetVendor, fn ($q) => $q->where('vendor_id', $targetVendor->id))
            ->count();

        $this->info("Berhasil menambahkan {$created} testimoni baru (total ulasan published" . ($targetVendor ? " {$targetVendor->name}" : '') . ": {$finalPublished}).");

        return self::SUCCESS;
    }

    private function resolveVendor(string $identifier): ?Vendor
    {
        $vendor = Vendor::where('id', $identifier)
            ->orWhere('slug', $identifier)
            ->orWhere('email', $identifier)
            ->orWhere('name', $identifier)
            ->first();

        if ($vendor) {
            return $vendor;
        }

        $owner = User::where('email', $identifier)->first();

        return $owner ? Vendor::where('owner_user_id', $owner->id)->first() : null;
    }

    /** @return Collection<int, User> */
    private function ensureReviewers(): Collection
    {
        $role = Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']);
        $password = Hash::make('AnsWeddingReview!2026');
        $pool = collect();

        foreach (self::REVIEWER_NAMES as $i => $rawName) {
            $name = str_replace('&Amira', '& Amira', $rawName);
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
            $pool->push($user);
        }

        return $pool;
    }

    /** @return array<string, mixed> */
    private function buildReviewRow(User $reviewer, Vendor $vendor, ?Package $package, ?Service $service): array
    {
        $createdAt = now()->subDays(rand(1, 210))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
        $rating = self::RATING_WEIGHTS[array_rand(self::RATING_WEIGHTS)];
        $productName = $package?->name ?? $service?->name ?? 'Layanan Pernikahan';
        $categorySlug = $package?->category?->slug ?? $service?->category?->slug ?? '';

        $templates = $package
            ? self::PACKAGE_COMMENTS
            : (self::CATEGORY_COMMENTS[$categorySlug] ?? self::DEFAULT_COMMENTS);

        $comment = strtr($templates[array_rand($templates)], [
            ':product' => $productName,
            ':vendor' => $vendor->name,
            ':city' => $vendor->city ?: 'Indonesia',
        ]) . self::CLOSING_VARIATIONS[array_rand(self::CLOSING_VARIATIONS)];

        $timestamp = $createdAt->format('Y-m-d H:i:s');

        return [
            'id' => (string) Str::orderedUuid(),
            'user_id' => $reviewer->id,
            'booking_id' => null,
            'vendor_id' => $vendor->id,
            'package_id' => $package?->id,
            'service_id' => $service?->id,
            'rating' => $rating,
            'title' => $rating === 5 ? 'Sangat Memuaskan & Direkomendasikan' : 'Layanan Bagus & Profesional',
            'comment' => $comment,
            'is_verified' => true,
            'status' => 'published',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
    }
}
