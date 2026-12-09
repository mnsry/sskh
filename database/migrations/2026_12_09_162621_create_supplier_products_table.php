<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->string('supplier_sku')->nullable();

            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->char('currency', 3)->default('IRR');

            $table->decimal('minimum_order_quantity', 15, 3)->default(1);

            $table->unsignedInteger('lead_time_days')->nullable();

            $table->boolean('is_available')->default(true);

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(['supplier_id', 'product_id']);

            $table->index(['product_id', 'is_available']);
            $table->index('supplier_sku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_products');
    }
};