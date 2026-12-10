<?php

namespace App\Models\Marketing;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebEvent extends Model
{
    protected $table = 'web_events';

    protected $fillable = [
        'visitor_session_id',
        'content_id',
        'channel_id',
        'event_type',
        'event_name',
        'page_url',
        'referrer_url',
        'event_data',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'event_data' => 'array',
            'occurred_at' => 'datetime',
        ];
    }

    public function visitorSession(): BelongsTo
    {
        return $this->belongsTo(
            VisitorSession::class,
            'visitor_session_id'
        );
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(
            Content::class,
            'content_id'
        );
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(
            Channel::class,
            'channel_id'
        );
    }
}
