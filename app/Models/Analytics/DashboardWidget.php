<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DashboardWidget extends Model
{
    protected $table = 'dashboard_widgets';

    protected $fillable = [
        'dashboard_id',
        'widget_type',
        'title',
        'query_config',
        'settings',
        'position',
        'refresh_interval',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'dashboard_id' => 'integer',
            'query_config' => 'array',
            'settings' => 'array',
            'position' => 'array',
            'refresh_interval' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function dashboard(): BelongsTo
    {
        return $this->belongsTo(Dashboard::class, 'dashboard_id');
    }
}