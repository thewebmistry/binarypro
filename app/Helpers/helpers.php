<?php

use App\Models\Setting;

if (!function_exists('currency_symbol')) {
    function currency_symbol(): string
    {
        try {
            return Setting::get('base_currency_symbol', '₹');
        } catch (\Throwable $e) {
            return '₹';
        }
    }
}

if (!function_exists('currency_code')) {
    function currency_code(): string
    {
        try {
            return Setting::get('base_currency', 'INR');
        } catch (\Throwable $e) {
            return 'INR';
        }
    }
}

if (!function_exists('format_currency')) {
    function format_currency(float|int|string|null $amount, int $decimals = 2): string
    {
        $symbol = currency_symbol();
        $num = is_numeric($amount) ? (float) $amount : 0.0;
        return $symbol . number_format($num, $decimals);
    }
}

if (!function_exists('site_name')) {
    function site_name(): string
    {
        try {
            return Setting::get('site_name', 'Tohila');
        } catch (\Throwable $e) {
            return 'Tohila';
        }
    }
}

if (!function_exists('company_name')) {
    function company_name(): string
    {
        try {
            return Setting::get('company_name', 'Tohila Technologies');
        } catch (\Throwable $e) {
            return 'Tohila Technologies';
        }
    }
}
