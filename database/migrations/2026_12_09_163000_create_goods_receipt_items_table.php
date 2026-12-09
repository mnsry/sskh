
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goods_receipt_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('goods_receipt_id')
                ->constrained('goods_receipts')
                ->cascadeOnDelete();

            $table->foreignId('purchase_order_item_id')
                ->constrained('purchase_order_items')
                ->restrictOnDelete();

            $table->decimal('quantity_received', 15, 3)->default(0);
            $table->decimal('quantity_accepted', 15, 3)->default(0);
            $table->decimal('quantity_rejected', 15, 3)->default(0);

            $table->decimal('unit_cost', 15, 2)->default(0);

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(
                ['goods_receipt_id', 'purchase_order_item_id'],
                'gr_items_receipt_order_unique'
            );

            $table->index('purchase_order_item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods_receipt_items');
    }
};
