<?php

namespace Database\Factories;

use App\Models\Vendor;
use App\Support\WeddingCatalogDefaults;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortfolioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vendor_id' => Vendor::inRandomOrder()->first()?->id ?? Vendor::factory(),
            'title' => 'Pernikahan ' . $this->faker->firstName() . ' & ' . $this->faker->firstName(),
            'slug' => $this->faker->unique()->slug(),
            'couple_name' => $this->faker->firstName() . ' & ' . $this->faker->firstName(),
            'wedding_date' => $this->faker->date(),
            'location' => 'Gedung Pernikahan ' . $this->faker->city(),
            'cover_url' => $this->faker->randomElement(WeddingCatalogDefaults::showcaseImages()),
            'is_featured' => $this->faker->boolean(30),
        ];
    }
}
