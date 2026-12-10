<?php

namespace App\Models\Support;

use App\Models\Technical\EquipmentInstance;
use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warranty extends Model
{
    use SoftDeletes;

    protected $table = 'warranties';

    protected $fillable = [
        'project_id',
        'equipment_instance_id',
        'warranty_code',
        'title',
        'provider',
        'description',
        'terms',
        'exclusions',
        'start_date',
        'end_date',
        'status',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'file_size' => 'integer',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function equipmentInstance(): BelongsTo
    {
        return $this->belongsTo(
            EquipmentInstance::class,
            'equipment_instance_id'
        );
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
