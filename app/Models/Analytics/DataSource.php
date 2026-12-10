<?php

namespace App\Models\Analytics;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataSource extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'source_type',
        'description',
        'connection_driver',
        'connection_config',
        'credentials_reference',
        'status',
        'last_synced_at',
        'last_error',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'connection_config' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function datasetDataSources(): HasMany
    {
        return $this->hasMany(DatasetDataSource::class);
    }

    public function datasets(): BelongsToMany
    {
        return $this->belongsToMany(
            Dataset::class,
            'dataset_data_sources'
        );
    }
}
