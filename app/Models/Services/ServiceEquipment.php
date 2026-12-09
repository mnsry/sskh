<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceEquipment extends Model
{
    protected $table = 'service_equipment';

    protected $fillable = [
        'service_id',
        'equipment_type_id',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
            'equipment_type_id' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(
            Service::class,
            'service_id'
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
