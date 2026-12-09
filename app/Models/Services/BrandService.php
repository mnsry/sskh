<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandService extends Model
{
    protected $table = 'brand_service';

    protected $fillable = [
        'brand_id',
        'service_id',
    ];

    protected function casts(): array
    {
        return [
            'brand_id' => 'integer',
            'service_id' => 'integer',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(
            Brand::class,
            'brand_id'
        );
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(
            Service::class,
            'service_id'
        );
    }
}
