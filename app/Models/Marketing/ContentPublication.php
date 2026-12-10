<?php

namespace App\Models\Marketing;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentPublication extends Model
{
    protected $table = 'content_publications';

    protected $fillable = [
        'content_id',
        'channel_id',
        'campaign_id',
        'published_by',
        'status',
        'scheduled_at',
        'published_at',
        'published_url',
        'description',
        'view_count',
        'like_count',
        'comment_count',
        'share_count',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
            'view_count' => 'integer',
            'like_count' => 'integer',
            'comment_count' => 'integer',
            'share_count' => 'integer',
        ];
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

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(
            Campaign::class,
            'campaign_id'
        );
    }

    public function publishedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'published_by'
        );
    }
}
