<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('member_code')->unique()->index(); // e.g. BP-100001
            $table->foreignId('sponsor_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('placement_parent_id')->nullable()->constrained('members')->nullOnDelete();
            $table->enum('placement_side', ['left', 'right'])->nullable()->index();
            $table->string('status')->default('active')->index(); // pending, active, inactive, suspended, blocked, terminated
            $table->string('kyc_status')->default('pending')->index(); // pending, submitted, verified, rejected
            $table->foreignId('rank_id')->nullable()->index();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('personal_bv', 16, 2)->default(0.00);
            $table->decimal('personal_pv', 16, 2)->default(0.00);
            $table->decimal('total_earned', 16, 2)->default(0.00);
            $table->decimal('total_withdrawn', 16, 2)->default(0.00);
            $table->timestamp('joining_date')->useCurrent();
            $table->timestamp('activated_at')->nullable();
            $table->string('country', 100)->default('United States');
            $table->string('currency', 10)->default('USD');
            $table->string('language', 10)->default('en');
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('zip_code', 20)->nullable();
            $table->json('payout_preferences')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('binary_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('left_child_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('right_child_id')->nullable()->constrained('members')->nullOnDelete();
            $table->integer('tree_depth')->default(0)->index();
            $table->text('materialized_path')->nullable(); // e.g. "1/4/9/"
            $table->integer('left_count')->default(0);
            $table->integer('right_count')->default(0);
            $table->integer('left_active_count')->default(0);
            $table->integer('right_active_count')->default(0);
            $table->decimal('total_left_bv', 16, 2)->default(0.00);
            $table->decimal('total_right_bv', 16, 2)->default(0.00);
            $table->decimal('carry_forward_left', 16, 2)->default(0.00);
            $table->decimal('carry_forward_right', 16, 2)->default(0.00);
            $table->decimal('lifetime_matched_bv', 16, 2)->default(0.00);
            $table->timestamp('last_matched_at')->nullable();
            $table->timestamps();
        });

        Schema::create('genealogy_closures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ancestor_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('descendant_id')->constrained('members')->cascadeOnDelete();
            $table->integer('depth')->default(1);
            $table->enum('side', ['left', 'right'])->nullable(); // side relative to direct branch
            $table->enum('tree_type', ['binary', 'sponsor'])->default('binary');
            $table->timestamps();

            $table->unique(['ancestor_id', 'descendant_id', 'tree_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genealogy_closures');
        Schema::dropIfExists('binary_positions');
        Schema::dropIfExists('members');
    }
};
