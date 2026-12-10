<?php

namespace App\Models\Technical;

use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommissioningTest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'equipment_instance_id',
        'title',
        'test_type',
        'description',
        'test_procedure',
        'expected_result',
        'actual_result',
        'status',
        'failure_reason',
        'corrective_action',
        'tested_at',
        'tested_by',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'tested_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function equipmentInstance(): BelongsTo
    {
        return $this->belongsTo(EquipmentInstance::class);
    }

    public function testedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
