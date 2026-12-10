<?php

namespace App\Models\Marketing;

use App\Models\CRM\Lead;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConversionEvent extends Model
{
    protected $table = 'conversion_events';

    protected $fillable = [
        'visitor_session_id',
        'lead_id',
        'content_id',
        'campaign_id',
        'conversion_type',
        'conversion_source',
        'conversion_value',
        'currency',
        'conversion_data',
        'converted_at',
    ];

    protected function casts(): array
    {
        return [
            'conversion_value' => 'decimal:2',
            'conversion_data' => 'array',
            'converted_at' => 'datetime',
        ];
    }

    public function visitorSession(): BelongsTo
    {
        return $this->belongsTo(
            VisitorSession::class,
            'visitor_session_id'
        );
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(
            Lead::class,
            'lead_id'
        );
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(
            Content::class,
            'content_id'
        );
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(
            Campaign::class,
            'campaign_id'
        );
    }
}
