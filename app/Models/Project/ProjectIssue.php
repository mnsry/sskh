<?php

namespace App\Models\Project;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectIssue extends Model
{
    use SoftDeletes;

    protected $table = 'project_issues';

    protected $fillable = [
        'project_id',
        'project_task_id',
        'issue_type',
        'title',
        'description',
        'severity',
        'status',
        'identified_at',
        'due_date',
        'resolved_at',
        'assigned_to',
        'created_by',
        'resolution',
    ];

    protected function casts(): array
    {
        return [
            'project_id' => 'integer',
            'project_task_id' => 'integer',
            'identified_at' => 'datetime',
            'due_date' => 'date',
            'resolved_at' => 'datetime',
            'assigned_to' => 'integer',
            'created_by' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(ProjectTask::class, 'project_task_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
