<?php

namespace App\Models\Sales;

use App\Models\Services\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimateItem extends Model
{
    protected $table = 'estimate_items';

    protected $fillable = [
        'estimate_id',
        'cost_category_id',
        'service_id',
        'title',
        'description',
        'item_type',
        'quantity',
        'unit',
        'unit_price',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'estimate_id' => 'integer',
            'cost_category_id' => 'integer',
            'service_id' => 'integer',
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function estimate(): BelongsTo
    {
        return $this->belongsTo(Estimate::class, 'estimate_id');
    }

    public function costCategory(): BelongsTo
    {
        return $this->belongsTo(CostCategory::class, 'cost_category_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}