<?php

namespace App\Models\Marketing;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Content extends Model
{
    use SoftDeletes;

    protected $table = 'contents';

    protected $fillable = [
        'category_id',
        'created_by',
        'title',
        'slug',
        'content_type',
        'excerpt',
        'body',
        'featured_image',
        'video_url',
        'status',
        'is_featured',
        'view_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'view_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            ContentCategory::class,
            'category_id'
        );
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function contentServices(): HasMany
    {
        return $this->hasMany(
            ContentService::class,
            'content_id'
        );
    }

    public function media(): HasMany
    {
        return $this->hasMany(
            ContentMedia::class,
            'content_id'
        );
    }

    public function publications(): HasMany
    {
        return $this->hasMany(
            ContentPublication::class,
            'content_id'
        );
    }

    public function trackingLinks(): HasMany
    {
        return $this->hasMany(
            TrackingLink::class,
            'content_id'
        );
    }

    public function webEvents(): HasMany
    {
        return $this->hasMany(
            WebEvent::class,
            'content_id'
        );
    }

    public function conversionEvents(): HasMany
    {
        return $this->hasMany(
            ConversionEvent::class,
            'content_id'
        );
    }
}
