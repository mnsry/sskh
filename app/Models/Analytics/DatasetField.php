<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatasetField extends Model
{
    protected $fillable = [
        'dataset_id',
        'field_name',
        'label',
        'data_type',
        'description',
        'is_nullable',
        'is_target',
        'is_feature',
        'config',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_nullable' => 'boolean',
            'is_target' => 'boolean',
            'is_feature' => 'boolean',
            'config' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }
}
