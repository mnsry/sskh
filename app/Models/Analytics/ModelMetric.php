<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelMetric extends Model
{
    protected $fillable = [
        'model_version_id',
        'metric_name',
        'metric_value',
        'evaluation_type',
        'dataset_split',
        'metadata',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'metric_value' => 'decimal:8',
            'metadata' => 'array',
            'evaluated_at' => 'datetime',
        ];
    }

    public function modelVersion(): BelongsTo
    {
        return $this->belongsTo(ModelVersion::class);
    }
}
