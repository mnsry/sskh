<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUp extends Model
{
    use SoftDeletes;

    protected $table = 'follow_ups';

    protected $fillable = [
        'customer_id',
        'lead_id',
        'assigned_to',
        'created_by',
        'title',
        'description',
        'due_at',
        'completed_at',
        'status',
        'priority',
        'result',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'lead_id' => 'integer',
            'assigned_to' => 'integer',
            'created_by' => 'integer',
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id'
        );
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(
            Lead::class,
            'lead_id'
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
}
