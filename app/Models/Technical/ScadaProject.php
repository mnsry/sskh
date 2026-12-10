<?php

namespace App\Models\Technical;

use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScadaProject extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'title',
        'platform',
        'software_name',
        'software_version',
        'architecture',
        'communication_protocols',
        'description',
        'file_path',
        'original_name',
        'file_extension',
        'file_size',
        'version',
        'is_latest',
        'uploaded_by',
        'developed_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'communication_protocols' => 'array',
            'file_size' => 'integer',
            'is_latest' => 'boolean',
            'developed_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
