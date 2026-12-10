<?php

namespace App\Models\Marketing;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;

    protected $table = 'campaigns';

    protected $fillable = [
        'channel_id',
        'created_by',
        'name',
        'slug',
        'campaign_type',
        'description',
        'objective',
        'budget',
        'actual_cost',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'actual_cost' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(
            Channel::class,
            'channel_id'
        );
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function publications(): HasMany
    {
        return $this->hasMany(
            ContentPublication::class,
            'campaign_id'
        );
    }

    public function trackingLinks(): HasMany
    {
        return $this->hasMany(
            TrackingLink::class,
            'campaign_id'
        );
    }
}
