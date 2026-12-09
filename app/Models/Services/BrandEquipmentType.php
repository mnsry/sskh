<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandEquipmentType extends Model
{
    protected $table = 'brand_equipment_type';

    protected $fillable = [
        'brand_id',
        'equipment_type_id',
    ];

    protected function casts(): array
    {
        return [
            'brand_id' => 'integer',
            'equipment_type_id' => 'integer',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(
            Brand::class,
            'brand_id'
        );
    }

    public function equipmentType(): BelongsTo
    {
        return $this->belongsTo(
            EquipmentType::class,
            'equipment_type_id'
        );
    }
}
