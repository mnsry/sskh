<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'user_id',
    'name',
    'mobile',
    'is_active',
    'last_active_at',
    'password',
])]
#[Hidden([
    'password',
    'remember_token',
    'firebase_token',
])]
class User extends Authenticatable
{
    use Notifiable,HasRoles, SoftDeletes;

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_active_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function permissionKeys(): array
    {
        return $this->getAllPermissions()->pluck('name')->values()->all();
    }

    public function fcmTokens()
    {
        return $this->hasMany(\App\Models\FcmToken::class);
    }
}
