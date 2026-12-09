<?php

namespace App\Models\ProjectRequests;

use App\Models\Services\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestService extends Model
{
    protected $table = 'request_services';

    protected $fillable = [
        'project_request_id',
        'service_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'project_request_id' => 'integer',
            'service_id' => 'integer',
        ];
    }

    public function projectRequest(): BelongsTo
    {
        return $this->belongsTo(ProjectRequest::class, 'project_request_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}