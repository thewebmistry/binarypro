<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Starter Pack',
                'slug' => 'starter-pack',
                'price' => 100.00,
                'bv' => 100.00,
                'pv' => 100.00,
                'direct_commission' => 10.00,
                'direct_commission_type' => 'percentage',
                'daily_capping' => 500.00,
                'max_pairs_per_day' => 5,
                'status' => 'active',
                'description' => 'Entry package for new members.',
                'features' => ['Binary Income Access', 'Direct Sponsor Bonus 10%', 'Daily Cap $500'],
            ],
            [
                'name' => 'Silver Pro',
                'slug' => 'silver-pro',
                'price' => 250.00,
                'bv' => 250.00,
                'pv' => 250.00,
                'direct_commission' => 10.00,
                'direct_commission_type' => 'percentage',
                'daily_capping' => 1000.00,
                'max_pairs_per_day' => 10,
                'status' => 'active',
                'description' => 'Intermediate package with enhanced daily payout caps.',
                'features' => ['Binary Income Access', 'Direct Sponsor Bonus 10%', 'Daily Cap $1,000', 'Priority Support'],
            ],
            [
                'name' => 'Gold Elite',
                'slug' => 'gold-elite',
                'price' => 500.00,
                'bv' => 500.00,
                'pv' => 500.00,
                'direct_commission' => 12.00,
                'direct_commission_type' => 'percentage',
                'daily_capping' => 2500.00,
                'max_pairs_per_day' => 25,
                'status' => 'active',
                'description' => 'High performance business builder tier.',
                'features' => ['Binary Income Access', 'Direct Sponsor Bonus 12%', 'Daily Cap $2,500', 'VIP Leadership Access'],
            ],
            [
                'name' => 'Diamond Leader',
                'slug' => 'diamond-leader',
                'price' => 1000.00,
                'bv' => 1000.00,
                'pv' => 1000.00,
                'direct_commission' => 15.00,
                'direct_commission_type' => 'percentage',
                'daily_capping' => 5000.00,
                'max_pairs_per_day' => 50,
                'status' => 'active',
                'description' => 'Maximum commission potential and maximum daily earnings.',
                'features' => ['Binary Income Access', 'Direct Sponsor Bonus 15%', 'Daily Cap $5,000', 'VIP Lounge & Annual Retreats'],
            ],
        ];

        foreach ($packages as $pkg) {
            Package::updateOrCreate(['slug' => $pkg['slug']], $pkg);
        }
    }
}
