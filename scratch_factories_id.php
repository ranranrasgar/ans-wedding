<?php

$factories = [
    'VendorFactory' => <<<'PHP'
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class VendorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'name' => $this->faker->company() . ' ' . $this->faker->randomElement(['Wedding', 'Organizer', 'Dekorasi', 'Photography', 'Katering', 'Studio']),
            'slug' => $this->faker->unique()->slug(),
            'description' => 'Kami adalah vendor pernikahan profesional yang siap mewujudkan momen bahagia Anda menjadi kenyataan yang tak terlupakan. Berpengalaman lebih dari ' . $this->faker->numberBetween(2, 15) . ' tahun.',
            'city' => $this->faker->city(),
            'province' => $this->faker->state(),
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'inactive']),
            'verification_status' => $this->faker->randomElement(['verified', 'verified', 'unverified', 'pending']),
            'average_rating' => $this->faker->randomFloat(1, 4.0, 5.0),
            'total_reviews' => $this->faker->numberBetween(0, 500),
        ];
    }
}
PHP,
    'ServiceFactory' => <<<'PHP'
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vendor;
use App\Models\Category;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $namaLayanan = [
            'Sewa Gedung Pernikahan', 'Paket Katering Prasmanan', 'Dekorasi Pelaminan Mewah',
            'Rias Pengantin Adat', 'Dokumentasi Foto & Video', 'Paket Pre-wedding Outdoor',
            'Sewa Mobil Pengantin', 'Paket Seserahan Lengkap', 'Hiburan Akustik Wedding',
            'MC Pernikahan Profesional', 'Sewa Gaun Pengantin', 'Paket Souvenir Eksklusif'
        ];

        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'name' => $this->faker->randomElement($namaLayanan) . ' ' . $this->faker->word(),
            'slug' => $this->faker->unique()->slug(),
            'description' => 'Layanan terbaik kami yang dirancang khusus untuk memenuhi kebutuhan hari spesial Anda. Dikerjakan oleh tim profesional kami dengan standar kualitas tinggi.',
            'short_description' => 'Layanan premium untuk melengkapi momen bahagia Anda.',
            'price' => $this->faker->numberBetween(10, 500) * 100000, // 1jt to 50jt
            'price_type' => $this->faker->randomElement(['fixed', 'starting_from', 'hourly']),
            'unit' => $this->faker->randomElement(['event', 'pax', 'jam', 'item']),
        ];
    }
}
PHP,
    'ServiceMediaFactory' => <<<'PHP'
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Service;

class ServiceMediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'service_id' => Service::inRandomOrder()->first()->id ?? Service::factory(),
            'media_type' => 'image',
            'url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80',
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
PHP,
    'PackageFactory' => <<<'PHP'
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vendor;
use App\Models\Category;

class PackageFactory extends Factory
{
    public function definition(): array
    {
        $basePrice = $this->faker->numberBetween(200, 1500) * 100000;
        $namaPaket = ['Intimate Wedding', 'Pernikahan Mewah', 'Paket Hemat', 'Paket Adat', 'Paket Gedung Lengkap', 'Paket Rumahan'];

        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'category_id' => Category::where('slug', 'complete-wedding')->first()->id ?? Category::inRandomOrder()->first()->id,
            'name' => 'Paket ' . $this->faker->randomElement($namaPaket) . ' ' . $this->faker->city(),
            'slug' => $this->faker->unique()->slug(),
            'description' => 'Rayakan cinta Anda dengan paket spesial ini. Dirancang khusus untuk pasangan yang mendambakan keindahan dan kenyamanan dengan sentuhan profesional dari kami.',
            'short_description' => 'Paket lengkap untuk mewujudkan hari pernikahan impian Anda.',
            'cover_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80',
            'base_price' => $basePrice,
            'original_price' => $this->faker->boolean(70) ? $basePrice * 1.2 : null,
            'guest_capacity' => $this->faker->randomElement([50, 100, 200, 300, 500, 1000]),
            'wedding_style' => $this->faker->randomElement(['Modern', 'Adat Jawa', 'Adat Sunda', 'Minimalis', 'Rustic', 'Glamour']),
            'status' => 'active',
            'featured' => $this->faker->boolean(20),
            'average_rating' => $this->faker->randomFloat(1, 4.0, 5.0),
            'total_reviews' => $this->faker->numberBetween(0, 200),
        ];
    }
}
PHP,
    'PackageItemFactory' => <<<'PHP'
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Package;
use App\Models\Service;

class PackageItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'package_id' => Package::inRandomOrder()->first()->id ?? Package::factory(),
            'service_id' => Service::inRandomOrder()->first()->id ?? Service::factory(),
            'quantity' => $this->faker->numberBetween(1, 3),
        ];
    }
}
PHP,
    'PortfolioFactory' => <<<'PHP'
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vendor;

class PortfolioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'title' => 'Pernikahan ' . $this->faker->firstName() . ' & ' . $this->faker->firstName(),
            'slug' => $this->faker->unique()->slug(),
            'couple_name' => $this->faker->firstName() . ' & ' . $this->faker->firstName(),
            'wedding_date' => $this->faker->date(),
            'location' => 'Gedung Pernikahan ' . $this->faker->city(),
            'cover_url' => 'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=800&q=80',
            'is_featured' => $this->faker->boolean(30),
        ];
    }
}
PHP,
    'PortfolioMediaFactory' => <<<'PHP'
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Portfolio;

class PortfolioMediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'portfolio_id' => Portfolio::inRandomOrder()->first()->id ?? Portfolio::factory(),
            'media_type' => 'image',
            'url' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=800&q=80',
        ];
    }
}
PHP
];

foreach ($factories as $name => $content) {
    file_put_contents("c:/laragon/www/Laravel/ans-wedding/database/factories/{$name}.php", $content);
    echo "Written {$name}.php\n";
}
