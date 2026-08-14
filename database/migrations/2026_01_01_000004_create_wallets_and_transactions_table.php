<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30); // main, income, fund, withdrawal, bonus
            $table->decimal('balance', 16, 2)->default(0.00);
            $table->decimal('hold_balance', 16, 2)->default(0.00);
            $table->string('currency', 10)->default('USD');
            $table->string('status', 20)->default('active'); // active, frozen
            $table->timestamps();

            $table->unique(['member_id', 'type']);
        });

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['credit', 'debit'])->index();
            $table->string('category', 50)->index(); // direct_commission, binary_matching, rank_bonus, fund_transfer, package_purchase, withdrawal, etc.
            $table->decimal('amount', 16, 2);
            $table->decimal('fee', 16, 2)->default(0.00);
            $table->decimal('balance_before', 16, 2);
            $table->decimal('balance_after', 16, 2);
            $table->string('currency', 10)->default('USD');
            $table->string('reference_type')->nullable();
            $table->string('reference_id')->nullable();
            $table->string('idempotency_key')->nullable()->unique();
            $table->string('description');
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('commission_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('source_member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('commission_type', 50)->index(); // direct_referral, binary_matching, rank_bonus, etc.
            $table->decimal('amount', 16, 2);
            $table->decimal('matched_bv_left', 16, 2)->default(0.00);
            $table->decimal('matched_bv_right', 16, 2)->default(0.00);
            $table->decimal('carry_forward_left', 16, 2)->default(0.00);
            $table->decimal('carry_forward_right', 16, 2)->default(0.00);
            $table->decimal('flushed_bv', 16, 2)->default(0.00);
            $table->string('status', 30)->default('settled')->index(); // calculated, settled, reversed, held
            $table->string('calculation_cycle', 50)->nullable(); // e.g. "cycle_2026_08_14"
            $table->date('cycle_date')->nullable()->index();
            $table->json('metadata')->nullable();
            $table->timestamp('settled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_transactions');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('wallets');
    }
};
