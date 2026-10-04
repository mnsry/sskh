<?php

namespace App\Support;

class FrontendRoutes
{
    public static function all(): array
    {
        return [
            'auth' => [
                'login' => route('login'),
                'loginStore' => route('login.store'),
                'forgotPassword' => route('password.forgot'),
                'forgotPasswordStore' => route('password.forgot.send'),
                'logout' => route('logout'),
            ],

            'dashboard' => route('dashboard'),

            'firebase' => [
                'token' => route('firebase.token'),
            ],

            'users' => [
                'index' => route('users.index'),
                'create' => route('users.create'),
                'store' => route('users.store'),
                'show' => route('users.show', ':id'),
                'edit' => route('users.edit', ':id'),
                'update' => route('users.update', ':id'),
                'trash' => route('users.trash'),
                'forceDestroy' => route('users.forceDestroy', ':id'),
                'destroy' => route('users.destroy', ':id'),
                'restore' => route('users.restore', ':id'),
                'toggleActive' => route('users.toggleActive', ':id'),
            ],

            'roles' => [
                'index' => route('roles.index'),
                'create' => route('roles.create'),
                'store' => route('roles.store'),
                'show' => route('roles.show', ':id'),
                'edit' => route('roles.edit', ':id'),
                'update' => route('roles.update', ':id'),
                'destroy' => route('roles.destroy', ':id'),
                'permissionsSync' => route('roles.permissionsSync', ':id'),
            ],
        ];
    }
}
