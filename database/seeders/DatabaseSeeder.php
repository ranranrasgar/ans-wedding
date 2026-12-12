<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Portfolio;
use App\Models\PortfolioMedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::create(['name' => 'admin', 'description' => 'Administrator']);
        $vendorRole = Role::create(['name' => 'vendor', 'description' => 'Vendor Partner']);
        $customerRole = Role::create(['name' => 'customer', 'description' => 'Customer']);

        // 2. Users
        $admin = User::create([
            'full_name' => 'Admin Super',
            'email' => 'admin@answedding.my.id',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
        ]);
        DB::table('user_roles')->insert(['user_id' => $admin->id, 'role_id' => $adminRole->id]);

        $vendorUser1 = User::create([
            'full_name' => 'Vendor Dekorasi',
            'email' => 'vendor1@answedding.my.id',
            'password' => Hash::make('password'),
            'phone' => '081234567891',
        ]);
        DB::table('user_roles')->insert(['user_id' => $vendorUser1->id, 'role_id' => $vendorRole->id]);

        // 3. Categories
        $catCatering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1]);
        $catDekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi', 'sort_order' => 2]);
        $catMakeup = Category::create(['name' => 'Make Up', 'slug' => 'make-up', 'sort_order' => 3]);
        $catDokumentasi = Category::create(['name' => 'Dokumentasi', 'slug' => 'dokumentasi', 'sort_order' => 4]);
        $catHiburan = Category::create(['name' => 'Hiburan', 'slug' => 'hiburan', 'sort_order' => 5]);
        
        $catPaketComplete = Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding', 'sort_order' => 6]);

        // 4. Vendor
        $vendor1 = Vendor::create([
            'owner_user_id' => $vendorUser1->id,
            'name' => 'Ans Wedding Decoration',
            'slug' => 'ans-wedding-decoration',
            'description' => 'Spesialis dekorasi pernikahan impian Anda.',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'status' => 'active',
            'verification_status' => 'verified',
            'average_rating' => 4.8,
            'total_reviews' => 24,
        ]);

        // 5. Services
        $service1 = Service::create([
            'vendor_id' => $vendor1->id,
            'category_id' => $catDekorasi->id,
            'name' => 'Dekorasi Pelaminan Eksklusif',
            'slug' => 'dekorasi-pelaminan-eksklusif',
            'description' => 'Dekorasi lengkap dengan bunga segar.',
            'short_description' => 'Dekorasi lengkap dengan bunga segar.',
            'price' => 15000000,
            'price_type' => 'fixed',
            'unit' => 'event',
        ]);

        ServiceMedia::create([
            'service_id' => $service1->id,
            'media_type' => 'image',
            'url' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=2070',
            'sort_order' => 1,
        ]);

        // 6. Packages
        $package1 = Package::create([
            'vendor_id' => $vendor1->id,
            'category_id' => $catPaketComplete->id,
            'name' => 'Paket Pernikahan Intimate',
            'slug' => 'paket-pernikahan-intimate',
            'description' => 'Paket lengkap untuk pernikahan intim maksimal 300 tamu.',
            'short_description' => 'Paket lengkap untuk pernikahan intim maksimal 300 tamu.',
            'cover_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070',
            'base_price' => 35000000,
            'original_price' => 40000000,
            'guest_capacity' => 300,
            'wedding_style' => 'Modern Minimalist',
            'featured' => true,
        ]);

        PackageItem::create([
            'package_id' => $package1->id,
            'service_id' => $service1->id,
            'quantity' => 1,
        ]);

        // 7. Portfolio
        $portfolio1 = Portfolio::create([
            'vendor_id' => $vendor1->id,
            'title' => 'Pernikahan Budi & Ani',
            'slug' => 'pernikahan-budi-ani',
            'couple_name' => 'Budi & Ani',
            'wedding_date' => '2026-05-14',
            'location' => 'Hotel Indonesia Kempinski',
            'cover_url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=2069',
            'is_featured' => true,
        ]);

        PortfolioMedia::create([
            'portfolio_id' => $portfolio1->id,
            'media_type' => 'image',
            'url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=2069',
        ]);
        
        DB::table('portfolio_services')->insert([
            'portfolio_id' => $portfolio1->id,
            'service_id' => $service1->id,
        ]);

        // 8. Bulk Generate Dummy Data (100+ items)
        $this->call([
            VendorSeeder::class,
            PackageSeeder::class,
            PortfolioSeeder::class,
        ]);
    }
}
