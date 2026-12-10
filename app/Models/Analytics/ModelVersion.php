<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelVersion extends Model
{
    protected $fillable = [
        'algorithm_id',
        'dataset_id',
        'analysis_run_id',
        'version',
        'name',
        'status',
        'artifact_path',
        'training_config',
        'metadata',
        'trained_at',
        'deployed_at',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'training_config' => 'array',
            'metadata' => 'array',
            'trained_at' => 'datetime',
            'deployed_at' => 'datetime',
        ];
    }

    public function algorithm(): BelongsTo
    {
        return $this->belongsTo(Algorithm::class);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function analysisRun(): BelongsTo
    {
        return $this->belongsTo(AnalysisRun::class);
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(ModelMetric::class);
    }
}
