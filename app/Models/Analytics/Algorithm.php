<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Algorithm extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'algorithm_type',
        'family',
        'framework',
        'framework_version',
        'description',
        'config_schema',
        'default_config',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'config_schema' => 'array',
            'default_config' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
