<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceSkill extends Model
{
    protected $table = 'service_skill';

    protected $fillable = [
        'service_id',
        'skill_id',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
            'skill_id' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(
            Service::class,
            'service_id'
        );
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(
            Skill::class,
            'skill_id'
        );
    }
}
