<?php

namespace App\Models\Analytics;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dashboard extends Model
{
    use SoftDeletes;

    protected $table = 'dashboards';

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'layout',
        'settings',
        'is_default',
        'visibility',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'layout' => 'array',
            'settings' => 'array',
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function widgets(): HasMany
    {
        return $this->hasMany(DashboardWidget::class, 'dashboard_id');
    }
}