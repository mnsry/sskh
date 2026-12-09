<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interaction extends Model
{
    use SoftDeletes;

    protected $table = 'interactions';

    protected $fillable = [
        'customer_id',
        'lead_id',
        'user_id',
        'type',
        'subject',
        'description',
        'interaction_at',
        'duration',
        'result',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'lead_id' => 'integer',
            'user_id' => 'integer',
            'interaction_at' => 'datetime',
            'duration' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id'
        );
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(
            Lead::class,
            'lead_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}
