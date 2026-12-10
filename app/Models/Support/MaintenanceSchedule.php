<?php

namespace App\Models\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceSchedule extends Model
{
    protected $table = 'maintenance_schedules';

    protected $fillable = [
        'maintenance_plan_id',
        'service_visit_id',
        'assigned_to',
        'scheduled_at',
        'completed_at',
        'status',
        'description',
        'result',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function maintenancePlan(): BelongsTo
    {
        return $this->belongsTo(
            MaintenancePlan::class,
            'maintenance_plan_id'
        );
    }

    public function serviceVisit(): BelongsTo
    {
        return $this->belongsTo(
            ServiceVisit::class,
            'service_visit_id'
        );
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
