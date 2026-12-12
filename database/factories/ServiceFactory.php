<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Vendor;
use App\Support\WeddingCatalogDefaults;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $category = Category::where('slug', '!=', 'complete-wedding')->inRandomOrder()->first()
            ?? Category::inRandomOrder()->first()
            ?? Category::factory()->create();

        $presets = WeddingCatalogDefaults::CATEGORY_SERVICES[$category->slug]
            ?? WeddingCatalogDefaults::CATEGORY_SERVICES['dekorasi'];
        $preset = $this->faker->randomElement($presets);

        return [
            'vendor_id' => Vendor::inRandomOrder()->first()?->id ?? Vendor::factory(),
            'category_id' => $category->id,
            'name' => $preset['name'] . ' ' . ucfirst($this->faker->unique()->word()),
            'slug' => $this->faker->unique()->slug(),
            'description' => 'Layanan terbaik kami yang dirancang khusus untuk memenuhi kebutuhan hari spesial Anda. Dikerjakan oleh tim profesional kami dengan standar kualitas tinggi.',
            'short_description' => 'Layanan premium ' . strtolower($category->name) . ' untuk melengkapi momen bahagia Anda.',
            'price' => $this->faker->numberBetween(10, 500) * 100000,
            'price_type' => $preset['price_type'],
            'unit' => $preset['unit'],
        ];
    }
}
