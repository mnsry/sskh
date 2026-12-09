<?php

namespace App\Models\Project;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Drawing extends Model
{
    use SoftDeletes;

    protected $table = 'drawings';

    protected $fillable = [
        'project_id',
        'title',
        'drawing_type',
        'drawing_number',
        'description',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'format',
        'version',
        'is_latest',
        'uploaded_by',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'project_id' => 'integer',
            'file_size' => 'integer',
            'is_latest' => 'boolean',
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
