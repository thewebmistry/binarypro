<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('epins', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->string('pin_hash')->nullable();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('used_by_id')->nullable()->constrained('members')->nullOnDelete();
            $table->decimal('value', 16, 2);
            $table->string('status', 30)->default('available')->index(); // generated, available, assigned, used, expired, cancelled
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('epin_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('epin_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('to_member_id')->constrained('members')->cascadeOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('epin_transfers');
        Schema::dropIfExists('epins');
    }
};
