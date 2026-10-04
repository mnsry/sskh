<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

trait AuthorizesPermission
{
    private function authorizePermission(string $permission): void
    {
        $user = Auth::user();

        if (! $user || ! $user->can($permission)) {

            throw new HttpResponseException(
                back()->with([
                    'message' => 'شما دسترسی لازم برای مشاهده یا انجام این عملیات را ندارید.',
                    'message_type' => 'warning',
                ])
            );
        }
    }
}