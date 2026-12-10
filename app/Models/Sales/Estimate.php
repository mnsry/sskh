<?php

namespace App\Models\Sales;

use App\Models\Project\Project;
use App\Models\ProjectRequests\ProjectRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estimate extends Model
{
    use SoftDeletes;
    
    protected $table = 'estimates';

    protected $fillable = [
        'project_request_id',
        'project_id',
        'estimate_code',
        'title',
        'description',
        'material_cost',
        'labor_cost',
        'service_cost',
        'other_cost',
        'profit_amount',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'material_cost' => 'decimal:2',
            'labor_cost' => 'decimal:2',
            'service_cost' => 'decimal:2',
            'other_cost' => 'decimal:2',
            'profit_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'approved_at' => 'datetime',
            'project_request_id' => 'integer',
            'project_id' => 'integer',
            'created_by' => 'integer',
            'approved_by' => 'integer',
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(EstimateItem::class, 'estimate_id');
    }
}