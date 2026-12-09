<?php

namespace App\Models\Sales;

use App\Models\User;
use App\Models\CRM\Customer;
use App\Models\ProjectRequests\ProjectRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    use SoftDeletes;

    protected $table = 'quotations';

    protected $fillable = [
        'customer_id',
        'project_request_id',
        'quotation_status_id',
        'quotation_code',
        'title',
        'description',
        'currency',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'issued_at',
        'valid_until',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'project_request_id' => 'integer',
            'quotation_status_id' => 'integer',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'issued_at' => 'datetime',
            'valid_until' => 'datetime',
            'created_by' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function projectRequest(): BelongsTo
    {
        return $this->belongsTo(ProjectRequest::class, 'project_request_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(QuotationStatus::class, 'quotation_status_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class, 'quotation_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(QuotationRevision::class, 'quotation_id');
    }
}