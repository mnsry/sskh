<?php

namespace App\Models\CRM;

use App\Models\CRM\Company;
use App\Models\CRM\CustomerSource;
use App\Models\CRM\CustomerType;
use App\Models\CRM\Contact;
use App\Models\CRM\Lead;
use App\Models\CRM\Interaction;
use App\Models\CRM\FollowUp;
use App\Models\CRM\Note;
use App\Models\CRM\CustomerFeedback;
use App\Models\CRM\CustomerSatisfaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use SoftDeletes;

    protected $table = 'customers';

    protected $fillable = [
        'user_id',
        'customer_type_id',
        'customer_source_id',
        'company_id',
        'customer_code',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'customer_type_id' => 'integer',
            'customer_source_id' => 'integer',
            'company_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customerType(): BelongsTo
    {
        return $this->belongsTo(CustomerType::class, 'customer_type_id');
    }

    public function customerSource(): BelongsTo
    {
        return $this->belongsTo(CustomerSource::class, 'customer_source_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'customer_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'customer_id');
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class, 'customer_id');
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class, 'customer_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'customer_id');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(CustomerFeedback::class, 'customer_id');
    }

    public function satisfactions(): HasMany
    {
        return $this->hasMany(CustomerSatisfaction::class, 'customer_id');
    }
}
