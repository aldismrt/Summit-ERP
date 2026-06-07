<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('barcode', 100)->nullable()->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('brand', 100)->nullable();
            $table->string('unit', 20)->default('pcs');  // pcs, kg, m, set
            $table->decimal('cost_price', 12, 2)->default(0);   // harga beli
            $table->decimal('sell_price', 12, 2)->default(0);   // harga jual
            $table->decimal('member_price', 12, 2)->nullable(); // harga member
            $table->decimal('rental_price_day', 12, 2)->nullable(); // harga sewa/hari
            $table->integer('stock')->default(0);
            $table->integer('stock_min')->default(5);   // alert restock
            $table->integer('stock_max')->default(100);
            $table->string('warehouse_location', 50)->nullable(); // rak/lokasi
            $table->boolean('is_rentable')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('image')->nullable();
            $table->decimal('weight', 8, 3)->nullable(); // kg
            $table->json('specs')->nullable();  // spesifikasi teknis (warna, ukuran, dll)
            $table->integer('warranty_months')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category_id', 'is_active']);
            $table->index('barcode');
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
