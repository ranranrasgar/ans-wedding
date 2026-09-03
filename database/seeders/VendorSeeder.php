<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\User;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 100 Vendors
        $vendors = Vendor::factory()->count(100)->create();

        // Each vendor has 2-5 services
        foreach ($vendors as $vendor) {
            $services = Service::factory()->count(rand(2, 5))->create([
                'vendor_id' => $vendor->id
            ]);

            // Each service has 1-3 media
            foreach ($services as $service) {
                ServiceMedia::factory()->count(rand(1, 3))->create([
                    'service_id' => $service->id
                ]);
            }
        }
    }
}
