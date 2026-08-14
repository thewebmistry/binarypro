<?php

namespace Database\Seeders;

use App\Models\Rank;
use Illuminate\Database\Seeder;

class RankSeeder extends Seeder
{
    public function run(): void
    {
        $ranks = [
            [
                'name' => 'Bronze Associate',
                'level' => 1,
                'min_personal_bv' => 100.00,
                'min_left_bv' => 500.00,
                'min_right_bv' => 500.00,
                'min_direct_active' => 2,
                'bonus_amount' => 50.00,
                'gift_description' => 'Bronze Certificate & Pin',
                'icon' => 'shield',
                'status' => 'active',
            ],
            [
                'name' => 'Silver Executive',
                'level' => 2,
                'min_personal_bv' => 250.00,
                'min_left_bv' => 2500.00,
                'min_right_bv' => 2500.00,
                'min_direct_active' => 4,
                'bonus_amount' => 250.00,
                'gift_description' => 'Silver Plated Watch',
                'icon' => 'award',
                'status' => 'active',
            ],
            [
                'name' => 'Gold Director',
                'level' => 3,
                'min_personal_bv' => 500.00,
                'min_left_bv' => 10000.00,
                'min_right_bv' => 10000.00,
                'min_direct_active' => 6,
                'bonus_amount' => 1000.00,
                'gift_description' => 'Apple iPad Pro',
                'icon' => 'star',
                'status' => 'active',
            ],
            [
                'name' => 'Diamond Ambassador',
                'level' => 4,
                'min_personal_bv' => 1000.00,
                'min_left_bv' => 50000.00,
                'min_right_bv' => 50000.00,
                'min_direct_active' => 10,
                'bonus_amount' => 5000.00,
                'gift_description' => 'Luxury International Holiday Tour for 2',
                'icon' => 'gem',
                'status' => 'active',
            ],
        ];

        foreach ($ranks as $rank) {
            Rank::updateOrCreate(['level' => $rank['level']], $rank);
        }
    }
}
