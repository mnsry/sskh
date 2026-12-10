<?php

namespace App\Models\Technical;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentParameter extends Model
{
    protected $fillable = [
        'equipment_instance_id',
        'parameter_name',
        'parameter_key',
        'parameter_type',
        'description',
        'parameter_value',
        'default_value',
        'unit',
        'min_value',
        'max_value',
        'is_configurable',
        'is_sensitive',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'min_value' => 'decimal:6',
            'max_value' => 'decimal:6',
            'is_configurable' => 'boolean',
            'is_sensitive' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function equipmentInstance(): BelongsTo
    {
        return $this->belongsTo(EquipmentInstance::class);
    }
}
