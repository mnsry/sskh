<?php

namespace App\Models\Sales;

use App\Models\CRM\Company;
use App\Models\CRM\Contact;
use App\Models\CRM\Customer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractParty extends Model
{
    protected $table = 'contract_parties';

    protected $fillable = [
        'contract_id',
        'customer_id',
        'company_id',
        'contact_id',
        'party_type',
        'name',
        'national_id',
        'phone',
        'email',
        'address',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'contract_id' => 'integer',
            'customer_id' => 'integer',
            'company_id' => 'integer',
            'contact_id' => 'integer',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
}