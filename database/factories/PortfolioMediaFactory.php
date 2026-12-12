<?php

namespace Database\Factories;

use App\Models\Portfolio;
use App\Support\WeddingCatalogDefaults;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortfolioMediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'portfolio_id' => Portfolio::inRandomOrder()->first()?->id ?? Portfolio::factory(),
            'media_type' => 'image',
            'url' => $this->faker->randomElement(WeddingCatalogDefaults::showcaseImages()),
        ];
    }
}
