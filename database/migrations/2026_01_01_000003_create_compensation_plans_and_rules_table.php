<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compensation_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('is_default')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('currency', 10)->default('USD');
            $table->string('pair_ratio', 20)->default('1:1'); // '1:1' or '2:1_or_1:2'
            $table->decimal('matching_percentage', 8, 2)->default(10.00); // e.g. 10% of matched volume
            $table->decimal('pair_value', 16, 2)->default(0.00); // or fixed amount per pair
            $table->decimal('min_matching_volume', 16, 2)->default(100.00);
            $table->decimal('daily_cap_amount', 16, 2)->default(1000.00);
            $table->decimal('weekly_cap_amount', 16, 2)->default(5000.00);
            $table->decimal('monthly_cap_amount', 16, 2)->default(20000.00);
            $table->boolean('carry_forward_enabled')->default(true);
            $table->decimal('flush_percentage', 8, 2)->default(0.00); // flush excess or % flush
            $table->decimal('direct_referral_percentage', 8, 2)->default(10.00);
            $table->boolean('require_sponsor_each_leg')->default(true); // Must have at least 1 direct referral on left and 1 on right to qualify
            $table->boolean('require_active_package')->default(true);
            $table->text('description')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        Schema::create('commission_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compensation_plan_id')->constrained()->cascadeOnDelete();
            $table->string('rule_name');
            $table->string('rule_type'); // direct_referral, binary_matching, rank_bonus, leadership_bonus
            $table->string('calculation_frequency')->default('daily'); // instant, daily, weekly, monthly
            $table->json('criteria')->nullable();
            $table->json('payout_formula')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_rules');
        Schema::dropIfExists('compensation_plans');
    }
};
