<?php

namespace Database\Factories;

use App\Models\Service;
use App\Support\WeddingCatalogDefaults;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceMediaFactory extends Factory
{
    public function definition(): array
    {
        $service = Service::with('category')->inRandomOrder()->first();
        $images = WeddingCatalogDefaults::imagesForCategory($service?->category?->slug);

        return [
            'service_id' => $service?->id ?? Service::factory(),
            'media_type' => 'image',
            'url' => $this->faker->randomElement($images),
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
