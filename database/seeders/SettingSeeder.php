<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Tohila', 'group' => 'general', 'type' => 'string', 'is_public' => true, 'description' => 'System Platform Name'],
            ['key' => 'site_currency', 'value' => 'USD', 'group' => 'financial', 'type' => 'string', 'is_public' => true, 'description' => 'Base Currency Code'],
            ['key' => 'currency_symbol', 'value' => '$', 'group' => 'financial', 'type' => 'string', 'is_public' => true, 'description' => 'Base Currency Symbol'],
            ['key' => 'min_withdrawal_amount', 'value' => '25.00', 'group' => 'financial', 'type' => 'float', 'is_public' => false, 'description' => 'Minimum withdrawal payout limit'],
            ['key' => 'max_withdrawal_amount', 'value' => '5000.00', 'group' => 'financial', 'type' => 'float', 'is_public' => false, 'description' => 'Maximum withdrawal single payout limit'],
            ['key' => 'withdrawal_fee_percentage', 'value' => '5.00', 'group' => 'financial', 'type' => 'float', 'is_public' => false, 'description' => 'Standard withdrawal processing fee (%)'],
            ['key' => 'withdrawal_tax_percentage', 'value' => '0.00', 'group' => 'financial', 'type' => 'float', 'is_public' => false, 'description' => 'Tax / TDS withholding percentage'],
            ['key' => 'withdrawal_require_kyc', 'value' => '1', 'group' => 'kyc', 'type' => 'boolean', 'is_public' => false, 'description' => 'Require approved KYC before withdrawal'],
            ['key' => 'company_name', 'value' => 'Tohila', 'group' => 'general', 'type' => 'string', 'is_public' => true, 'description' => 'Corporate Company Name'],
            ['key' => 'support_email', 'value' => 'support@webmistry.com', 'group' => 'general', 'type' => 'string', 'is_public' => true, 'description' => 'Support Email Address'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
