<?php

namespace App\Models\CRM;

use App\Models\Services\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadService extends Model
{
    protected $table = 'lead_services';

    protected $fillable = [
        'lead_id',
        'service_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'lead_id' => 'integer',
            'service_id' => 'integer',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(
            Lead::class,
            'lead_id'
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
