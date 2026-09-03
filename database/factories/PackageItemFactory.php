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