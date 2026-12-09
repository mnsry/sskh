<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductBrand extends Model
{
    protected $table = 'product_brands';

    protected $fillable = [
        'title',
        'slug',
        'country',
        'website',
        'logo',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_product_brand',
            'product_brand_id',
            'product_id'
        )->withTimestamps();
    }
}
