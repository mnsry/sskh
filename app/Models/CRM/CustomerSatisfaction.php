<?php

namespace App\Models\CRM;

use App\Models\User;
use App\Models\Project\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerSatisfaction extends Model
{
    protected $table = 'customer_satisfaction';

    protected $fillable = [
        'customer_id',
        'project_id',
        'submitted_by',
        'overall_score',
        'quality_score',
        'delivery_score',
        'support_score',
        'communication_score',
        'comments',
        'improvement_suggestions',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'project_id' => 'integer',
            'submitted_by' => 'integer',
            'overall_score' => 'integer',
            'quality_score' => 'integer',
            'delivery_score' => 'integer',
            'support_score' => 'integer',
            'communication_score' => 'integer',
            'evaluated_at' => 'datetime',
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

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}