<?php

namespace App\Models\Module06;

use App\Models\Project\Project;
use App\Models\Sales\ContractItem;
use App\Models\Services\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectService extends Model
{
    protected $table = 'project_services';

    protected $fillable = [
        'project_id',
        'service_id',
        'contract_item_id',
        'description',
        'status',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'project_id' => 'integer',
            'service_id' => 'integer',
            'contract_item_id' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function contractItem(): BelongsTo
    {
        return $this->belongsTo(ContractItem::class, 'contract_item_id');
    }
}