<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $table = 'brands';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'logo',
        'website',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function equipmentTypes(): BelongsToMany
    {
        return $this->belongsToMany(
            EquipmentType::class,
            'brand_equipment_type',
            'brand_id',
            'equipment_type_id'
        )->withTimestamps();
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(
            Service::class,
            'brand_service',
            'brand_id',
            'service_id'
        )->withTimestamps();
    }

    public function equipmentTypeLinks(): HasMany
    {
        return $this->hasMany(
            BrandEquipmentType::class,
            'brand_id'
        );
    }

    public function serviceLinks(): HasMany
    {
        return $this->hasMany(
            BrandService::class,
            'brand_id'
        );
    }
}
