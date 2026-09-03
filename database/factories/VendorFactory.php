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