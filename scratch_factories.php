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
            'name' => $this->faker->company() . ' ' . $this->faker->randomElement(['Decoration', 'Makeup', 'Photography', 'Catering']),
            'slug' => $this->faker->unique()->slug(),
            'description' => $this->faker->paragraphs(3, true),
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
        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'name' => $this->faker->words(3, true),
            'slug' => $this->faker->unique()->slug(),
            'description' => $this->faker->paragraphs(2, true),
            'short_description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(1000000, 50000000),
            'price_type' => $this->faker->randomElement(['fixed', 'starting_from', 'hourly']),
            'unit' => $this->faker->randomElement(['event', 'pax', 'hour', 'item']),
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
        $basePrice = $this->faker->numberBetween(20000000, 150000000);
        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'category_id' => Category::where('slug', 'complete-wedding')->first()->id ?? Category::inRandomOrder()->first()->id,
            'name' => 'Paket ' . $this->faker->words(2, true),
            'slug' => $this->faker->unique()->slug(),
            'description' => $this->faker->paragraphs(3, true),
            'short_description' => $this->faker->sentence(),
            'cover_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80',
            'base_price' => $basePrice,
            'original_price' => $this->faker->boolean(70) ? $basePrice * 1.2 : null,
            'guest_capacity' => $this->faker->randomElement([50, 100, 200, 300, 500, 1000]),
            'wedding_style' => $this->faker->randomElement(['Modern', 'Traditional', 'Minimalist', 'Rustic', 'Glamour']),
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
            'location' => $this->faker->city() . ' Hotel',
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
