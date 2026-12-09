<?php

namespace App\Models\Project;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectPhoto extends Model
{
    use SoftDeletes;

    protected $table = 'project_photos';

    protected $fillable = [
        'project_id',
        'title',
        'photo_type',
        'description',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'thumbnail_path',
        'taken_at',
        'uploaded_by',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'project_id' => 'integer',
            'file_size' => 'integer',
            'taken_at' => 'datetime',
            'uploaded_by' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
