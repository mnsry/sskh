<?php

namespace App\Models\Technical;

use App\Models\Project\Project;
use App\Models\Support\MaintenancePlan;
use App\Models\Support\MaintenanceRecord;
use App\Models\Support\Warranty;
use App\Models\Inventory\Product;
use App\Models\Inventory\ProductBrand;
use App\Models\Services\EquipmentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EquipmentInstance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'equipment_type_id',
        'product_id',
        'product_brand_id',
        'title',
        'model',
        'serial_number',
        'asset_code',
        'location',
        'installation_position',
        'technical_description',
        'technical_specs',
        'installed_at',
        'commissioned_at',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'technical_specs' => 'array',
            'installed_at' => 'date',
            'commissioned_at' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function equipmentType(): BelongsTo
    {
        return $this->belongsTo(EquipmentType::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productBrand(): BelongsTo
    {
        return $this->belongsTo(ProductBrand::class);
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(EquipmentParameter::class);
    }

    public function maintenancePlans(): HasMany
    {
        return $this->hasMany(MaintenancePlan::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function warranties(): HasMany
    {
        return $this->hasMany(Warranty::class);
    }
}
