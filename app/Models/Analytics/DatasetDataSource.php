<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatasetDataSource extends Model
{
    protected $fillable = [
        'dataset_id',
        'data_source_id',
        'sync_mode',
        'mapping_config',
        'is_active',
        'last_synced_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'mapping_config' => 'array',
            'is_active' => 'boolean',
            'last_synced_at' => 'datetime',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function dataSource(): BelongsTo
    {
        return $this->belongsTo(DataSource::class);
    }
}
