<?php

namespace App\Models\Technical;

use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HmiProgram extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'title',
        'manufacturer',
        'hmi_model',
        'software_name',
        'software_version',
        'description',
        'file_path',
        'original_name',
        'file_extension',
        'file_size',
        'version',
        'is_latest',
        'uploaded_by',
        'programmed_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'is_latest' => 'boolean',
            'programmed_at' => 'datetime',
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
