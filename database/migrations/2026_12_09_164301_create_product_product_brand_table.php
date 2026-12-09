
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_product_brand', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('product_brand_id')
                ->constrained('product_brands')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['product_id', 'product_brand_id'],
                'product_brand_product_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_product_brand');
    }
};
