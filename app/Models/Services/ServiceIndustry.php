<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceIndustry extends Model
{
    protected $table = 'service_industries';

    protected $fillable = [
        'service_id',
        'industry_id',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
            'industry_id' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(
            Service::class,
            'service_id'
        );
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(
            Industry::class,
            'industry_id'
        );
    }
}
