<?php

$images = [
    'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80',
    'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80',
    'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=800&q=80',
    'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=800&q=80',
    'https://images.unsplash.com/photo-1596704017254-9b121068fb31?w=800&q=80',
    'https://images.unsplash.com/photo-1542042161784-26ab9e041e89?w=800&q=80',
    'https://images.unsplash.com/photo-1509927083803-4bd519298ac4?w=800&q=80',
    'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=800&q=80',
    'https://images.unsplash.com/photo-1532712938310-34cb3982ef74?w=800&q=80',
    'https://images.unsplash.com/photo-1537633552985-df8429e8048b?w=800&q=80',
    'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&q=80',
    'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=800&q=80',
    'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=80',
    'https://images.unsplash.com/photo-1620662736427-b8a198f52ed2?w=800&q=80',
    'https://images.unsplash.com/photo-1505934333218-8fe21ff8ce23?w=800&q=80',
];

$imagesCode = var_export($images, true);

$factories = [
    'ServiceMediaFactory' => <<<PHP
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Service;

class ServiceMediaFactory extends Factory
{
    public function definition(): array
    {
        \$images = {$imagesCode};
        return [
            'service_id' => Service::inRandomOrder()->first()->id ?? Service::factory(),
            'media_type' => 'image',
            'url' => \$this->faker->randomElement(\$images),
            'sort_order' => \$this->faker->numberBetween(1, 10),
        ];
    }
}
PHP,
    'PackageFactory' => <<<PHP
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vendor;
use App\Models\Category;

class PackageFactory extends Factory
{
    public function definition(): array
    {
        \$basePrice = \$this->faker->numberBetween(200, 1500) * 100000;
        \$namaPaket = ['Intimate Wedding', 'Pernikahan Mewah', 'Paket Hemat', 'Paket Adat', 'Paket Gedung Lengkap', 'Paket Rumahan'];
        \$images = {$imagesCode};

        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'category_id' => Category::where('slug', 'complete-wedding')->first()->id ?? Category::inRandomOrder()->first()->id,
            'name' => 'Paket ' . \$this->faker->randomElement(\$namaPaket) . ' ' . \$this->faker->city(),
            'slug' => \$this->faker->unique()->slug(),
            'description' => 'Rayakan cinta Anda dengan paket spesial ini. Dirancang khusus untuk pasangan yang mendambakan keindahan dan kenyamanan dengan sentuhan profesional dari kami.',
            'short_description' => 'Paket lengkap untuk mewujudkan hari pernikahan impian Anda.',
            'cover_url' => \$this->faker->randomElement(\$images),
            'base_price' => \$basePrice,
            'original_price' => \$this->faker->boolean(70) ? \$basePrice * 1.2 : null,
            'guest_capacity' => \$this->faker->randomElement([50, 100, 200, 300, 500, 1000]),
            'wedding_style' => \$this->faker->randomElement(['Modern', 'Adat Jawa', 'Adat Sunda', 'Minimalis', 'Rustic', 'Glamour']),
            'status' => 'active',
            'featured' => \$this->faker->boolean(20),
            'average_rating' => \$this->faker->randomFloat(1, 4.0, 5.0),
            'total_reviews' => \$this->faker->numberBetween(0, 200),
        ];
    }
}
PHP,
    'PortfolioFactory' => <<<PHP
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vendor;

class PortfolioFactory extends Factory
{
    public function definition(): array
    {
        \$images = {$imagesCode};
        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'title' => 'Pernikahan ' . \$this->faker->firstName() . ' & ' . \$this->faker->firstName(),
            'slug' => \$this->faker->unique()->slug(),
            'couple_name' => \$this->faker->firstName() . ' & ' . \$this->faker->firstName(),
            'wedding_date' => \$this->faker->date(),
            'location' => 'Gedung Pernikahan ' . \$this->faker->city(),
            'cover_url' => \$this->faker->randomElement(\$images),
            'is_featured' => \$this->faker->boolean(30),
        ];
    }
}
PHP,
    'PortfolioMediaFactory' => <<<PHP
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Portfolio;

class PortfolioMediaFactory extends Factory
{
    public function definition(): array
    {
        \$images = {$imagesCode};
        return [
            'portfolio_id' => Portfolio::inRandomOrder()->first()->id ?? Portfolio::factory(),
            'media_type' => 'image',
            'url' => \$this->faker->randomElement(\$images),
        ];
    }
}
PHP
];

foreach ($factories as $name => $content) {
    file_put_contents("c:/laragon/www/Laravel/ans-wedding/database/factories/{$name}.php", $content);
    echo "Written {$name}.php\n";
}
