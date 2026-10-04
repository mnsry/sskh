<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesPermission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    use AuthorizesPermission;

    public function index(Request $request): Response
    {
        $this->authorizePermission('roles.view');

        $search = trim($request->input('search', ''));

        $roles = Role::query()
            ->withCount('users')
            ->withCount('permissions')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return inertia('Roles/Index', [
            'roles' => $roles,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorizePermission('roles.create');

        return inertia('Roles/Form', [
            'role' => null,
            'permissions' => $this->permissions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizePermission('roles.create');

        $validated = $request->validate(
            $this->rules()
        );

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        if (! empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return to_route('roles.index')->with([
            'message' => "نقش «{$role->name}» با موفقیت ایجاد شد.",
            'message_type' => 'success',
        ]);
    }

    public function show(Role $role): Response
    {
        $this->authorizePermission('roles.view');

        $role->load('permissions');

        return inertia('Roles/Show', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'guard_name' => $role->guard_name,
                'users_count' => $role->users()->count(),
                'permissions' => $role->permissions
                    ->pluck('name')
                    ->values(),
                'created_at' => $role->created_at,
                'updated_at' => $role->updated_at,
            ],
        ]);
    }

    public function edit(Role $role): Response
    {
        $this->authorizePermission('roles.edit');

        $role->load('permissions');

        return inertia('Roles/Form', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions
                    ->pluck('name')
                    ->values(),
            ],
            'permissions' => $this->permissions(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->authorizePermission('roles.edit');

        /*
        |--------------------------------------------------------------------------
        | Protected system-manager
        |--------------------------------------------------------------------------
        |
        | این Role کاملاً قفل است.
        | حتی ID 1 هم اجازه تغییر آن را ندارد.
        |
        */

        if ($this->isSuperAdminRole($role)) {
            return back()->with([
                'message' => 'نقش «system-manager» یک نقش سیستمی است و قابل تغییر نیست.',
                'message_type' => 'warning',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            $this->rules($role)
        );

        /*
        |--------------------------------------------------------------------------
        | user-manager
        |--------------------------------------------------------------------------
        |
        | اسم user-manager قابل تغییر نیست.
        |
        */

        if ($this->isUserManagerRole($role)) {
            $validated['name'] = $role->name;
        }

        /*
        |--------------------------------------------------------------------------
        | Role Name
        |--------------------------------------------------------------------------
        */

        $role->update([
            'name' => $validated['name'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Permissions
        |--------------------------------------------------------------------------
        */

        $canManagePermissions = $this->canManageRolePermissions($role);

        if ($canManagePermissions) {
            $role->syncPermissions(
                $validated['permissions'] ?? []
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Permission Warning
        |--------------------------------------------------------------------------
        |
        | اگر کاربر اجازه تغییر Permissionهای این Role را نداشته باشد،
        | تغییر Permissionها اعمال نمی‌شود و پیام مناسب نمایش داده می‌شود.
        |
        */

        if (! $canManagePermissions) {
            return to_route('roles.index')->with([
                'message' => "نقش «{$role->name}» ویرایش شد؛ اما دسترسی‌های نقش شما قابل تغییر نیست.",
                'message_type' => 'warning',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return to_route('roles.index')->with([
            'message' => "نقش «{$role->name}» با موفقیت ویرایش شد.",
            'message_type' => 'success',
        ]);
    }

    public function destroy(Role $role): RedirectResponse{
        $this->authorizePermission('roles.delete');

        if ($this->isProtectedRole($role)) {
            return back()->with([
                'message' => "نقش «{$role->name}» یک نقش سیستمی است و قابل حذف نیست.",
                'message_type' => 'warning',
            ]);
        }

        if ($role->users()->exists()) {
            return back()->with([
                'message' => "نقش «{$role->name}» به کاربر متصل است و تا زمان جدا شدن کاربران قابل حذف نیست.",
                'message_type' => 'warning',
            ]);
        }

        $roleTitle = $role->name;

        $role->delete();

        return to_route('roles.index')->with([
            'message' => "نقش «{$roleTitle}» با موفقیت حذف شد.",
            'message_type' => 'danger',
        ]);
    }

    public function syncPermissions(Request $request,Role $role): RedirectResponse {
        $this->authorizePermission('roles.assign-permissions');

        /*
        |--------------------------------------------------------------------------
        | system-manager
        |--------------------------------------------------------------------------
        |
        | هیچ‌کس حتی ID 1 نمی‌تواند Permissionهای این Role را تغییر دهد.
        |
        */

        if ($this->isSuperAdminRole($role)) {
            return back()->with([
                'message' => 'دسترسی‌های نقش «system-manager» قابل تغییر نیست.',
                'message_type' => 'warning',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Own Role Protection
        |--------------------------------------------------------------------------
        |
        | کاربر نمی‌تواند Permissionهای Roleای را که خودش دارد تغییر دهد.
        |
        */

        if (! $this->canManageRolePermissions($role)) {
            return back()->with([
                'message' => "شما نمی‌توانید دسترسی‌های نقشی را که به حساب خودتان متصل است تغییر دهید.",
                'message_type' => 'warning',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Sync
        |--------------------------------------------------------------------------
        */

        $role->syncPermissions(
            $validated['permissions'] ?? []
        );

        return to_route('roles.edit', $role)->with([
            'message' => "دسترسی‌های نقش «{$role->name}» با موفقیت بروزرسانی شد.",
            'message_type' => 'success',
        ]);
    }

    private function rules(?Role $role = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',

                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role?->id),
            ],

            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [
                'string',

                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ];
    }

    private function permissions()
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Protected Roles
    |--------------------------------------------------------------------------
    */

    private function isProtectedRole(Role $role): bool
    {
        return in_array($role->name, [
            'system-manager',
            'user-manager',
        ], true);
    }

    /*
    |--------------------------------------------------------------------------
    | system-manager
    |--------------------------------------------------------------------------
    */

    private function isSuperAdminRole(Role $role): bool
    {
        return $role->name === 'system-manager';
    }

    /*
    |--------------------------------------------------------------------------
    | user-manager
    |--------------------------------------------------------------------------
    */

    private function isUserManagerRole(Role $role): bool
    {
        return $role->name === 'user-manager';
    }

    /*
    |--------------------------------------------------------------------------
    | Role Permission Management
    |--------------------------------------------------------------------------
    |
    | ID 1 می‌تواند Permission هر Role غیر از system-manager را تغییر دهد.
    |
    | سایر کاربران فقط زمانی می‌توانند Permissionهای یک Role را تغییر دهند
    | که آن Role به خودشان متصل نباشد.
    |
    */

    private function canManageRolePermissions(Role $role): bool
    {
        $currentUser = auth()->user();

        if (! $currentUser) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | system-manager همیشه قفل است.
        |--------------------------------------------------------------------------
        */

        if ($this->isSuperAdminRole($role)) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | ID 1
        |--------------------------------------------------------------------------
        |
        | سوپر ادمین می‌تواند Permission سایر Roleها را مدیریت کند.
        |
        */

        if ($currentUser->id === 1) {
            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | User's Own Role
        |--------------------------------------------------------------------------
        |
        | کاربر نمی‌تواند Permissionهای Roleای را که خودش دارد تغییر دهد.
        |
        */

        return ! $currentUser->roles()
            ->whereKey($role->id)
            ->exists();
    }
}
