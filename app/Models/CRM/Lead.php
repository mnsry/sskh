<?php

namespace App\Models\CRM;

use App\Models\Services\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lead extends Model
{
    use SoftDeletes;

    protected $table = 'leads';

    protected $fillable = [
        'customer_id',
        'lead_source_id',
        'lead_status_id',
        'title',
        'description',
        'estimated_budget',
        'priority',
        'assigned_to',
        'created_by',
        'converted_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'lead_source_id' => 'integer',
            'lead_status_id' => 'integer',
            'estimated_budget' => 'decimal:2',
            'assigned_to' => 'integer',
            'created_by' => 'integer',
            'converted_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id'
        );
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(
            LeadSource::class,
            'lead_source_id'
        );
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(
            LeadStatus::class,
            'lead_status_id'
        );
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'assigned_to'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function leadServices(): HasMany
    {
        return $this->hasMany(
            LeadService::class,
            'lead_id'
        );
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(
            Service::class,
            'lead_services',
            'lead_id',
            'service_id'
        )
        ->withPivot([
            'id',
            'description',
        ])
        ->withTimestamps();
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(
            Interaction::class,
            'lead_id'
        );
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(
            FollowUp::class,
            'lead_id'
        );
    }

    public function notes(): HasMany
    {
        return $this->hasMany(
            Note::class,
            'lead_id'
        );
    }
}
