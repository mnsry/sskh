<?php

namespace App\Models\ProjectRequests;

use App\Models\Project\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectLocation extends Model
{
    protected $table = 'project_locations';

    protected $fillable = [
        'project_request_id',
        'project_id',
        'title',
        'country',
        'province',
        'city',
        'district',
        'address',
        'postal_code',
        'latitude',
        'longitude',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'project_request_id' => 'integer',
            'project_id' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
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
}