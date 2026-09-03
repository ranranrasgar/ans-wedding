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
        $images = array (
  0 => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80',
  1 => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80',
  2 => 'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=800&q=80',
  3 => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=800&q=80',
  4 => 'https://images.unsplash.com/photo-1596704017254-9b121068fb31?w=800&q=80',
  5 => 'https://images.unsplash.com/photo-1542042161784-26ab9e041e89?w=800&q=80',
  6 => 'https://images.unsplash.com/photo-1509927083803-4bd519298ac4?w=800&q=80',
  7 => 'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=800&q=80',
  8 => 'https://images.unsplash.com/photo-1532712938310-34cb3982ef74?w=800&q=80',
  9 => 'https://images.unsplash.com/photo-1537633552985-df8429e8048b?w=800&q=80',
  10 => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&q=80',
  11 => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=800&q=80',
  12 => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=80',
  13 => 'https://images.unsplash.com/photo-1620662736427-b8a198f52ed2?w=800&q=80',
  14 => 'https://images.unsplash.com/photo-1505934333218-8fe21ff8ce23?w=800&q=80',
);

        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'category_id' => Category::where('slug', 'complete-wedding')->first()->id ?? Category::inRandomOrder()->first()->id,
            'name' => 'Paket ' . $this->faker->randomElement($namaPaket) . ' ' . $this->faker->city(),
            'slug' => $this->faker->unique()->slug(),
            'description' => 'Rayakan cinta Anda dengan paket spesial ini. Dirancang khusus untuk pasangan yang mendambakan keindahan dan kenyamanan dengan sentuhan profesional dari kami.',
            'short_description' => 'Paket lengkap untuk mewujudkan hari pernikahan impian Anda.',
            'cover_url' => $this->faker->randomElement($images),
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