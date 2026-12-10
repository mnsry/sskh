<?php

namespace App\Models\Support;

use App\Models\CRM\Customer;
use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceVisit extends Model
{
    use SoftDeletes;

    protected $table = 'service_visits';

    protected $fillable = [
        'customer_id',
        'project_id',
        'performed_by',
        'visit_number',
        'visit_type',
        'status',
        'description',
        'findings',
        'actions_taken',
        'scheduled_at',
        'started_at',
        'completed_at',
        'cost',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'cost' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function maintenanceSchedules(): HasMany
    {
        return $this->hasMany(MaintenanceSchedule::class, 'service_visit_id');
    }
}
