<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuotationStatus extends Model
{
    protected $table = 'quotation_statuses';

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

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class, 'quotation_status_id');
    }
}