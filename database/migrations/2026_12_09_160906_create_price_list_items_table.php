<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_list_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('price_list_id')
                ->constrained('price_lists')
                ->cascadeOnDelete();

            $table->foreignId('service_id')
                ->nullable()
                ->constrained('services')
                ->restrictOnDelete();

            $table->foreignId('equipment_type_id')
                ->nullable()
                ->constrained('equipment_types')
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('item_type')->default('other');

            $table->string('unit')->nullable();

            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('min_quantity', 15, 3)->default(1);
            $table->decimal('max_quantity', 15, 3)->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['price_list_id', 'is_active']);
            $table->index('item_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_list_items');
    }
};