<?php

namespace App\Models\Analytics;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DecisionLog extends Model
{
    protected $fillable = [
        'recommendation_id',
        'decided_by',
        'decision',
        'reason',
        'decision_data',
        'decided_at',
        'outcome_status',
        'outcome_data',
        'outcome_notes',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'decision_data' => 'array',
            'outcome_data' => 'array',
            'decided_at' => 'datetime',
            'evaluated_at' => 'datetime',
        ];
    }

    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class);
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
