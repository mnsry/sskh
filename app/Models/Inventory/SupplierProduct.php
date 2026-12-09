<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierProduct extends Model
{
    protected $table = 'supplier_products';

    protected $fillable = [
        'supplier_id',
        'product_id',
        'supplier_sku',
        'purchase_price',
        'currency',
        'minimum_order_quantity',
        'lead_time_days',
        'is_available',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'supplier_id' => 'integer',
            'product_id' => 'integer',
            'purchase_price' => 'decimal:2',
            'minimum_order_quantity' => 'decimal:3',
            'lead_time_days' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
