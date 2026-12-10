<?php

namespace App\Models\Marketing;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Channel extends Model
{
    use SoftDeletes;

    protected $table = 'channels';

    protected $fillable = [
        'name',
        'slug',
        'platform',
        'url',
        'username',
        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(
            Campaign::class,
            'channel_id'
        );
    }

    public function publications(): HasMany
    {
        return $this->hasMany(
            ContentPublication::class,
            'channel_id'
        );
    }

    public function trackingLinks(): HasMany
    {
        return $this->hasMany(
            TrackingLink::class,
            'channel_id'
        );
    }

    public function webEvents(): HasMany
    {
        return $this->hasMany(
            WebEvent::class,
            'channel_id'
        );
    }
}
