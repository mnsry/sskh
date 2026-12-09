<?php

namespace App\Models\ProjectRequests;

use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectRequirement extends Model
{
    use SoftDeletes;

    protected $table = 'project_requirements';

    protected $fillable = [
        'project_request_id',
        'project_id',
        'title',
        'category',
        'description',
        'value',
        'unit',
        'is_mandatory',
        'is_verified',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'project_request_id' => 'integer',
            'project_id' => 'integer',
            'is_mandatory' => 'boolean',
            'is_verified' => 'boolean',
            'verified_by' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function projectRequest(): BelongsTo
    {
        return $this->belongsTo(ProjectRequest::class, 'project_request_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}