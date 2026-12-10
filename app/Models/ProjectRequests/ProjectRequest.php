<?php

namespace App\Models\ProjectRequests;

use App\Models\User;
use App\Models\CRM\Customer;
use App\Models\CRM\Lead;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectRequest extends Model
{
    use SoftDeletes;

    protected $table = 'project_requests';

    protected $fillable = [
        'customer_id',
        'lead_id',
        'request_code',
        'title',
        'description',
        'status',
        'priority',
        'requested_at',
        'reviewed_at',
        'reviewed_by',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'lead_id' => 'integer',
            'reviewed_by' => 'integer',
            'created_by' => 'integer',
            'requested_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function requestServices(): HasMany
    {
        return $this->hasMany(RequestService::class, 'project_request_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(ProjectLocation::class, 'project_request_id');
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(ProjectRequirement::class, 'project_request_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(RequestAnswer::class, 'project_request_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(RequestAttachment::class, 'project_request_id');
    }
}