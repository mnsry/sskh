<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
   
    public function run(): void
    {
        $permissions = [
            // Users
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.restore',
            'users.force-delete',
            'users.toggle-active',
            'users.assign-roles',

            // Roles
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            'roles.assign-permissions',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        $roles = [
            'system-manager' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
                'users.restore',
                'users.force-delete',
                'users.toggle-active',
                'users.assign-roles',

                'roles.view',
                'roles.create',
                'roles.edit',
                'roles.delete',
                'roles.assign-permissions',
            ],

            'user-manager' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
                'users.restore',
                'users.force-delete',
                'users.toggle-active',
                'users.assign-roles',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($rolePermissions);
        }

        $user = User::updateOrCreate(
            [
                'mobile' => '09153903097',
            ],
            [
                'name' => 'مسعود منصوری',
                'password' => '06213710m',
                'is_active' => true,
                'last_active_at' => null,
                'user_id' => null,
            ]
        );

        $user->syncRoles([
            'system-manager',
        ]);
    }
}