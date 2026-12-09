<?php

namespace App\Models\Sales;

use App\Models\Services\Service;
use App\Models\Services\EquipmentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceListItem extends Model
{
    protected $table = 'price_list_items';

    protected $fillable = [
        'price_list_id',
        'service_id',
        'equipment_type_id',
        'title',
        'description',
        'item_type',
        'unit',
        'unit_price',
        'min_quantity',
        'max_quantity',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_list_id' => 'integer',
            'service_id' => 'integer',
            'equipment_type_id' => 'integer',
            'unit_price' => 'decimal:2',
            'min_quantity' => 'decimal:3',
            'max_quantity' => 'decimal:3',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(PriceList::class, 'price_list_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function equipmentType(): BelongsTo
    {
        return $this->belongsTo(EquipmentType::class, 'equipment_type_id');
    }
}