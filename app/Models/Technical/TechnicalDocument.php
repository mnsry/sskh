<?php

namespace App\Models\Technical;

use App\Models\Project\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TechnicalDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'title',
        'document_type',
        'description',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'version',
        'document_date',
        'uploaded_by',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'document_date' => 'date',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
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
