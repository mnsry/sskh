<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvoiceStatus extends Model
{
    protected $table = 'invoice_statuses';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'is_final',
        'is_success',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_final' => 'boolean',
            'is_success' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'invoice_status_id');
    }
}
