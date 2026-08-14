<?php

namespace Database\Seeders;

use App\Models\CompensationPlan;
use Illuminate\Database\Seeder;

class CompensationPlanSeeder extends Seeder
{
    public function run(): void
    {
        CompensationPlan::firstOrCreate(
            ['code' => 'STANDARD_BINARY'],
            [
                'name' => 'Standard Binary Plan',
                'is_default' => true,
                'is_active' => true,
                'currency' => 'USD',
                'pair_ratio' => '1:1',
                'matching_percentage' => 10.00,
                'pair_value' => 0.00,
                'min_matching_volume' => 100.00,
                'daily_cap_amount' => 1000.00,
                'weekly_cap_amount' => 5000.00,
                'monthly_cap_amount' => 20000.00,
                'carry_forward_enabled' => true,
                'flush_percentage' => 0.00,
                'direct_referral_percentage' => 10.00,
                'require_sponsor_each_leg' => true,
                'require_active_package' => true,
                'description' => 'Standard 1:1 Binary Compensation Plan with 10% matching volume and 10% direct sponsor bonus.',
            ]
        );
    }
}
