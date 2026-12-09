<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_category_id')
                ->constrained('product_categories')
                ->restrictOnDelete();

            $table->string('sku')->unique();

            $table->string('title');
            $table->string('model')->nullable();
            $table->string('technical_code')->nullable();

            $table->longText('description')->nullable();
            $table->json('technical_specs')->nullable();

            $table->string('unit')->default('piece');

            $table->string('image')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('title');
            $table->index('model');
            $table->index('technical_code');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};