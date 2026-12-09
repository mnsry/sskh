<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quotation_id')
                ->constrained('quotations')
                ->cascadeOnDelete();

            $table->foreignId('estimate_item_id')
                ->nullable()
                ->constrained('estimate_items')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('item_type')->default('other');

            $table->decimal('quantity', 15, 3)->default(1);
            $table->string('unit')->nullable();

            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['quotation_id', 'item_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
    }
};