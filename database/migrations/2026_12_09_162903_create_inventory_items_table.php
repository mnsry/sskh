<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('reserved_quantity', 15, 3)->default(0);

            $table->decimal('minimum_quantity', 15, 3)->default(0);
            $table->decimal('maximum_quantity', 15, 3)->nullable();

            $table->decimal('average_unit_cost', 15, 2)->default(0);

            $table->timestamp('last_transaction_at')->nullable();

            $table->timestamps();

            $table->unique(['product_id', 'warehouse_id']);

            $table->index('warehouse_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};