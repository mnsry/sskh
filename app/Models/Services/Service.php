<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use SoftDeletes;

    protected $table = 'services';

    protected $fillable = [
        'service_category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'image',
        'seo_title',
        'seo_description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'service_category_id' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            ServiceCategory::class,
            'service_category_id'
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            ServiceItem::class,
            'service_id'
        );
    }

    public function industries(): BelongsToMany
    {
        return $this->belongsToMany(
            Industry::class,
            'service_industries',
            'service_id',
            'industry_id'
        )->withTimestamps();
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(
            Skill::class,
            'service_skills',
            'service_id',
            'skill_id'
        )->withTimestamps();
    }

    public function equipmentTypes(): BelongsToMany
    {
        return $this->belongsToMany(
            EquipmentType::class,
            'service_equipment',
            'service_id',
            'equipment_type_id'
        )->withTimestamps();
    }

    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(
            Brand::class,
            'brand_service',
            'service_id',
            'brand_id'
        )->withTimestamps();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(
            ServiceDocument::class,
            'service_id'
        );
    }
}
