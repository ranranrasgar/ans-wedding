<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;
use App\Models\PortfolioMedia;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 100 Portfolios
        $portfolios = Portfolio::factory()->count(100)->create();

        // Each portfolio has 3-6 media
        foreach ($portfolios as $portfolio) {
            PortfolioMedia::factory()->count(rand(3, 6))->create([
                'portfolio_id' => $portfolio->id
            ]);
        }
    }
}
