<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {

        // ─── Rental (sewa alat) ─────────────────────────────────
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_number', 30)->unique();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->enum('status', ['active', 'overdue', 'returned', 'cancelled'])->default('active');
            $table->date('start_date');
            $table->date('expected_return_date');
            $table->date('actual_return_date')->nullable();
            $table->decimal('total_price', 12, 2)->default(0);
            $table->decimal('deposit', 12, 2)->default(0);
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->string('id_card_number', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('rental_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->string('product_name');
            $table->integer('qty');
            $table->decimal('price_per_day', 12, 2);
            $table->integer('days');
            $table->decimal('subtotal', 12, 2);
            $table->enum('condition_out', ['good', 'minor_damage', 'major_damage'])->default('good');
            $table->enum('condition_in', ['good', 'minor_damage', 'major_damage'])->nullable();
            $table->timestamps();
        });

        // ─── Service (servis alat) ──────────────────────────────
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_number', 30)->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained(); // penerima
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['received', 'diagnosing', 'waiting_parts', 'in_progress', 'done', 'delivered', 'cancelled'])->default('received');
            $table->string('item_name');          // nama alat yang diservis
            $table->string('item_brand', 100)->nullable();
            $table->text('complaint');            // keluhan pelanggan
            $table->text('diagnosis')->nullable();
            $table->text('action_taken')->nullable();
            $table->decimal('estimated_cost', 12, 2)->default(0);
            $table->decimal('final_cost', 12, 2)->default(0);
            $table->date('estimated_done_date')->nullable();
            $table->date('actual_done_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ─── Stock movements (mutasi stok) ─────────────────────
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->enum('type', ['in', 'out', 'adjustment', 'return', 'rental_out', 'rental_in']);
            $table->integer('qty');       // positif = masuk, negatif = keluar
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('reference_type')->nullable(); // transaction, purchase_order, etc
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('user_id')->constrained();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['product_id', 'created_at']);
        });

        // ─── Promotions ─────────────────────────────────────────
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->enum('type', ['percentage', 'fixed', 'buy_x_get_y', 'bundling'])->default('percentage');
            $table->decimal('value', 10, 2);           // % atau nominal
            $table->decimal('min_purchase', 12, 2)->default(0);
            $table->decimal('max_discount', 12, 2)->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('usage_count')->default(0);
            $table->boolean('member_only')->default(false);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ─── Point transactions ──────────────────────────────────
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->enum('type', ['earn', 'redeem', 'expire', 'adjust']);
            $table->integer('points');
            $table->integer('balance_after');
            $table->string('description');
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamps();
        });

        // ─── Cash register sessions ──────────────────────────────
        Schema::create('cash_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->decimal('opening_cash', 12, 2)->default(0);
            $table->decimal('closing_cash', 12, 2)->nullable();
            $table->decimal('expected_cash', 12, 2)->nullable();
            $table->decimal('difference', 12, 2)->nullable();
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cash_sessions');
        Schema::dropIfExists('point_transactions');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('services');
        Schema::dropIfExists('rental_items');
        Schema::dropIfExists('rentals');
    }
};
