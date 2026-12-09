<?php

namespace App\Models\CRM;

use App\Models\User;
use App\Models\Project\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerFeedback extends Model
{
    use SoftDeletes;

    protected $table = 'customer_feedback';

    protected $fillable = [
        'project_id',
        'customer_id',
        'submitted_by',
        'feedback_type',
        'subject',
        'message',
        'status',
        'response',
        'submitted_at',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'project_id' => 'integer',
            'customer_id' => 'integer',
            'submitted_by' => 'integer',
            'submitted_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}