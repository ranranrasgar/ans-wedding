<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vendor;
use App\Models\Category;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $namaLayanan = [
            'Sewa Gedung Pernikahan', 'Paket Katering Prasmanan', 'Dekorasi Pelaminan Mewah',
            'Rias Pengantin Adat', 'Dokumentasi Foto & Video', 'Paket Pre-wedding Outdoor',
            'Sewa Mobil Pengantin', 'Paket Seserahan Lengkap', 'Hiburan Akustik Wedding',
            'MC Pernikahan Profesional', 'Sewa Gaun Pengantin', 'Paket Souvenir Eksklusif'
        ];

        return [
            'vendor_id' => Vendor::inRandomOrder()->first()->id ?? Vendor::factory(),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'name' => $this->faker->randomElement($namaLayanan) . ' ' . $this->faker->word(),
            'slug' => $this->faker->unique()->slug(),
            'description' => 'Layanan terbaik kami yang dirancang khusus untuk memenuhi kebutuhan hari spesial Anda. Dikerjakan oleh tim profesional kami dengan standar kualitas tinggi.',
            'short_description' => 'Layanan premium untuk melengkapi momen bahagia Anda.',
            'price' => $this->faker->numberBetween(10, 500) * 100000, // 1jt to 50jt
            'price_type' => $this->faker->randomElement(['fixed', 'starting_from', 'hourly']),
            'unit' => $this->faker->randomElement(['event', 'pax', 'jam', 'item']),
        ];
    }
}