<?php

namespace App\Models\Marketing;

use App\Models\Services\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentService extends Model
{
    protected $table = 'content_services';

    protected $fillable = [
        'content_id',
        'service_id',
    ];

    public function content(): BelongsTo
    {
        return $this->belongsTo(
            Content::class,
            'content_id'
        );
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(
            Service::class,
            'service_id'
        );
    }
}
