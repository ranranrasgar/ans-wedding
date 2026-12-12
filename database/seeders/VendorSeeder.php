<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Vendor;
use App\Support\WeddingCatalogDefaults;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::where('slug', '!=', 'complete-wedding')->get();
        $showcase = WeddingCatalogDefaults::showcaseImages();

        $vendors = Vendor::factory()->count(100)->create()->each(function (Vendor $vendor, int $i) use ($showcase) {
            $vendor->update(['cover_url' => $showcase[$i % count($showcase)]]);
        });

        foreach ($vendors as $vendor) {
            $chosenCategories = $categories->shuffle()->take(rand(2, min(4, $categories->count())));

            foreach ($chosenCategories as $category) {
                $presets = WeddingCatalogDefaults::CATEGORY_SERVICES[$category->slug]
                    ?? WeddingCatalogDefaults::CATEGORY_SERVICES['dekorasi'];
                $preset = $presets[array_rand($presets)];
                $name = $preset['name'] . ' ' . $vendor->city;

                $service = Service::create([
                    'vendor_id' => $vendor->id,
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name) . '-' . Str::lower(Str::random(5)),
                    'description' => 'Layanan terbaik kami yang dirancang khusus untuk memenuhi kebutuhan hari spesial Anda.',
                    'short_description' => 'Layanan premium ' . strtolower($category->name) . ' dari ' . $vendor->name . '.',
                    'price' => rand((int) ($preset['price_min'] / 1000), (int) ($preset['price_max'] / 1000)) * 1000,
                    'price_type' => $preset['price_type'],
                    'unit' => $preset['unit'],
                    'status' => 'active',
                ]);

                $images = WeddingCatalogDefaults::imagesForCategory($category->slug);
                shuffle($images);
                foreach (array_slice($images, 0, rand(1, 3)) as $order => $url) {
                    ServiceMedia::create([
                        'service_id' => $service->id,
                        'media_type' => 'image',
                        'url' => $url,
                        'sort_order' => $order + 1,
                    ]);
                }
            }
        }
    }
}
