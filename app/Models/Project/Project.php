<?php

namespace App\Models\Project;

use App\Models\CRM\Customer;
use App\Models\Sales\Contract;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use SoftDeletes;

    protected $table = 'projects';

    protected $fillable = [
        'customer_id',
        'contract_id',
        'project_code',
        'title',
        'description',
        'status',
        'priority',
        'start_date',
        'planned_end_date',
        'actual_end_date',
        'budget_amount',
        'currency',
        'progress_percent',
        'manager_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'contract_id' => 'integer',
            'manager_id' => 'integer',
            'created_by' => 'integer',
            'start_date' => 'date',
            'planned_end_date' => 'date',
            'actual_end_date' => 'date',
            'budget_amount' => 'decimal:2',
            'progress_percent' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function services(): HasMany
    {
        return $this->hasMany(ProjectService::class, 'project_id');
    }

    public function stages(): HasMany
    {
        return $this->hasMany(ProjectStage::class, 'project_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class, 'project_id');
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class, 'project_id');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(ProjectIssue::class, 'project_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class, 'project_id');
    }

    public function drawings(): HasMany
    {
        return $this->hasMany(Drawing::class, 'project_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ProjectPhoto::class, 'project_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ProjectReport::class, 'project_id');
    }
}
