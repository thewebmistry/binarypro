<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 16, 2);
            $table->decimal('fee', 16, 2)->default(0.00);
            $table->decimal('tax_deduction', 16, 2)->default(0.00);
            $table->decimal('payable_amount', 16, 2);
            $table->string('payout_method', 50)->default('bank_transfer'); // bank_transfer, crypto_usdt, upi, manual
            $table->json('payout_details');
            $table->string('status', 30)->default('requested')->index(); // requested, under_review, approved, processing, paid, rejected, cancelled, reversed
            $table->text('admin_notes')->nullable();
            $table->text('reject_reason')->nullable();
            $table->string('transaction_reference')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
