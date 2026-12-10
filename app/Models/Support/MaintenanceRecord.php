<?php

namespace App\Models\Support;

use App\Models\Technical\EquipmentInstance;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceRecord extends Model
{
    use SoftDeletes;

    protected $table = 'maintenance_records';

    protected $fillable = [
        'equipment_instance_id',
        'title',
        'maintenance_type',
        'status',
        'description',
        'problem_description',
        'diagnosis',
        'actions_taken',
        'parts_replaced',
        'scheduled_at',
        'started_at',
        'completed_at',
        'next_maintenance_at',
        'labor_cost',
        'parts_cost',
        'total_cost',
        'currency',
        'performed_by',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'next_maintenance_at' => 'datetime',
            'labor_cost' => 'decimal:2',
            'parts_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    public function equipmentInstance(): BelongsTo
    {
        return $this->belongsTo(
            EquipmentInstance::class,
            'equipment_instance_id'
        );
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
