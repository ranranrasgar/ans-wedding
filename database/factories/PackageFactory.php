<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Vendor;
use App\Support\WeddingCatalogDefaults;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFactory extends Factory
{
    public function definition(): array
    {
        $basePrice = $this->faker->numberBetween(200, 1500) * 100000;
        $namaPaket = ['Intimate Wedding', 'Pernikahan Mewah', 'Paket Hemat', 'Paket Adat', 'Paket Gedung Lengkap', 'Paket Rumahan'];

        return [
            'vendor_id' => Vendor::inRandomOrder()->first()?->id ?? Vendor::factory(),
            'category_id' => Category::where('slug', 'complete-wedding')->first()?->id
                ?? Category::inRandomOrder()->first()?->id
                ?? Category::factory(),
            'name' => 'Paket ' . $this->faker->randomElement($namaPaket) . ' ' . $this->faker->city(),
            'slug' => $this->faker->unique()->slug(),
            'description' => 'Rayakan cinta Anda dengan paket spesial ini. Dirancang khusus untuk pasangan yang mendambakan keindahan dan kenyamanan dengan sentuhan profesional dari kami.',
            'short_description' => 'Paket lengkap untuk mewujudkan hari pernikahan impian Anda.',
            'cover_url' => $this->faker->randomElement(WeddingCatalogDefaults::showcaseImages()),
            'base_price' => $basePrice,
            'original_price' => $this->faker->boolean(70) ? $basePrice * 1.2 : null,
            'guest_capacity' => $this->faker->randomElement([50, 100, 200, 300, 500, 1000]),
            'wedding_style' => $this->faker->randomElement(['Modern', 'Adat Jawa', 'Adat Sunda', 'Minimalis', 'Rustic', 'Glamour']),
            'status' => 'active',
            'featured' => $this->faker->boolean(20),
            'average_rating' => 0,
            'total_reviews' => 0,
        ];
    }
}
