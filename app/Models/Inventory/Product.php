<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'product_category_id',
        'sku',
        'title',
        'model',
        'technical_code',
        'description',
        'technical_specs',
        'unit',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'product_category_id' => 'integer',
            'technical_specs' => 'array',
            'is_active' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(SupplierProduct::class, 'product_id');
    }

    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductBrand::class,
            'product_product_brand',
            'product_id',
            'product_brand_id'
        )->withTimestamps();
    }
}
