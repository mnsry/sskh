<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductBrandAssignment extends Pivot
{
    protected $table = 'product_product_brand';

    protected $fillable = [
        'product_id',
        'product_brand_id',
    ];

    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'product_brand_id' => 'integer',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function brand()
    {
        return $this->belongsTo(ProductBrand::class, 'product_brand_id');
    }
}
