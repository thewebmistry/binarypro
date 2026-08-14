<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price', 16, 2)->default(0.00);
            $table->decimal('bv', 16, 2)->default(0.00); // Business Volume
            $table->decimal('pv', 16, 2)->default(0.00); // Personal Volume
            $table->decimal('direct_commission', 16, 2)->default(0.00);
            $table->enum('direct_commission_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('daily_capping', 16, 2)->default(1000.00);
            $table->integer('max_pairs_per_day')->default(10);
            $table->string('status')->default('active')->index(); // active, inactive
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->string('category')->default('general');
            $table->decimal('price', 16, 2);
            $table->decimal('bv', 16, 2)->default(0.00);
            $table->decimal('pv', 16, 2)->default(0.00);
            $table->integer('stock')->default(100);
            $table->string('status')->default('active')->index();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('subtotal', 16, 2);
            $table->decimal('tax', 16, 2)->default(0.00);
            $table->decimal('discount', 16, 2)->default(0.00);
            $table->decimal('total_amount', 16, 2);
            $table->decimal('total_bv', 16, 2)->default(0.00);
            $table->decimal('total_pv', 16, 2)->default(0.00);
            $table->string('payment_method')->default('wallet'); // wallet, epin, bank, gateway
            $table->string('payment_status')->default('pending')->index(); // pending, paid, failed, refunded
            $table->string('order_status')->default('pending')->index(); // pending, processing, completed, cancelled
            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('item_name');
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 16, 2);
            $table->decimal('total_price', 16, 2);
            $table->decimal('bv', 16, 2)->default(0.00);
            $table->decimal('pv', 16, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('packages');
    }
};
