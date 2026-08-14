<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('level')->unique();
            $table->decimal('min_personal_bv', 16, 2)->default(0.00);
            $table->decimal('min_left_bv', 16, 2)->default(0.00);
            $table->decimal('min_right_bv', 16, 2)->default(0.00);
            $table->integer('min_direct_active')->default(0);
            $table->decimal('bonus_amount', 16, 2)->default(0.00);
            $table->string('gift_description')->nullable();
            $table->string('icon')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('member_ranks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rank_id')->constrained()->cascadeOnDelete();
            $table->timestamp('achieved_at')->useCurrent();
            $table->boolean('reward_claimed')->default(false);
            $table->timestamp('reward_claimed_at')->nullable();
            $table->timestamps();

            $table->unique(['member_id', 'rank_id']);
        });

        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('target_bv', 16, 2)->default(0.00);
            $table->decimal('reward_value', 16, 2)->default(0.00);
            $table->string('image')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rewards');
        Schema::dropIfExists('member_ranks');
        Schema::dropIfExists('ranks');
    }
};
