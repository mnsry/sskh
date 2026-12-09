<?php

namespace App\Models\ProjectRequests;

use App\Models\Services\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RequestQuestion extends Model
{
    protected $table = 'request_questions';

    protected $fillable = [
        'service_id',
        'title',
        'description',
        'type',
        'options',
        'is_required',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
            'options' => 'array',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(RequestAnswer::class, 'request_question_id');
    }
}