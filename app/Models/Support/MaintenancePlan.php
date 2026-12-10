<?php

namespace App\Models\Support;

use App\Models\Technical\EquipmentInstance;
use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenancePlan extends Model
{
    use SoftDeletes;

    protected $table = 'maintenance_plans';

    protected $fillable = [
        'equipment_instance_id',
        'project_id',
        'created_by',
        'title',
        'plan_type',
        'description',
        'instructions',
        'frequency_type',
        'frequency_value',
        'start_date',
        'end_date',
        'estimated_cost',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'frequency_value' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'estimated_cost' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function equipmentInstance(): BelongsTo
    {
        return $this->belongsTo(
            EquipmentInstance::class,
            'equipment_instance_id'
        );
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(MaintenanceSchedule::class, 'maintenance_plan_id');
    }
}
