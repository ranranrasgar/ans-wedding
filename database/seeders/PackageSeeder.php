<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Service;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 100 Packages
        $packages = Package::factory()->count(100)->create();

        // Get some services to attach
        $services = Service::all();

        // Each package has 3-8 items
        foreach ($packages as $package) {
            $numItems = rand(3, 8);
            if ($services->count() > 0) {
                $packageServices = $services->random(min($numItems, $services->count()));
                foreach ($packageServices as $service) {
                    PackageItem::factory()->create([
                        'package_id' => $package->id,
                        'service_id' => $service->id,
                    ]);
                }
            }
        }
    }
}
