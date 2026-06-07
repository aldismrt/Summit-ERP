<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('member_code', 20)->unique();
            $table->string('name');
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->date('birthdate')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->enum('tier', ['bronze', 'silver', 'gold', 'platinum'])->default('bronze');
            $table->integer('points')->default(0);
            $table->decimal('total_spend', 15, 2)->default(0);
            // Data khusus pendaki
            $table->string('shoe_size', 10)->nullable();
            $table->string('carrier_size', 10)->nullable();  // 30L, 50L, 60L, dll
            $table->json('mountains_climbed')->nullable();   // gunung yang pernah didaki
            $table->enum('experience_level', ['beginner', 'intermediate', 'expert'])->default('beginner');
            $table->boolean('is_active')->default(true);
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('customers'); }
};
