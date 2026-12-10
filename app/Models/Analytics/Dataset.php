<?php

namespace App\Models\Analytics;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dataset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'dataset_type',
        'status',
        'config',
        'last_collected_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'array',
            'last_collected_at' => 'datetime',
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

    public function dataSources(): BelongsToMany
    {
        return $this->belongsToMany(
            DataSource::class,
            'dataset_data_sources'
        );
    }

    public function fields(): HasMany
    {
        return $this->hasMany(DatasetField::class);
    }

    public function analysisRuns(): HasMany
    {
        return $this->hasMany(AnalysisRun::class);
    }
}
