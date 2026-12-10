<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Recommendation extends Model
{
    protected $fillable = [
        'analysis_run_id',
        'prediction_id',
        'target_type',
        'target_id',
        'recommendation_type',
        'title',
        'description',
        'priority',
        'confidence',
        'expected_impact',
        'recommendation_data',
        'status',
        'expires_at',
        'implemented_at',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'decimal:8',
            'expected_impact' => 'array',
            'recommendation_data' => 'array',
            'expires_at' => 'datetime',
            'implemented_at' => 'datetime',
        ];
    }

    public function analysisRun(): BelongsTo
    {
        return $this->belongsTo(AnalysisRun::class);
    }

    public function prediction(): BelongsTo
    {
        return $this->belongsTo(Prediction::class);
    }

    public function target(): MorphTo
    {
        return $this->morphTo('target', 'target_type', 'target_id');
    }
}
