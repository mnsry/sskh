<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesPermission;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Response;
use App\Services\ContentScopeService;

class UserController extends Controller
{
    use AuthorizesPermission;

    public function index(
    Request $request,
    ContentScopeService $contentScope
): Response {
    $this->authorizePermission('users.view');

    $search = trim($request->input('search', ''));

    $query = $contentScope->usersVisibleTo($request->user())
        ->select([
            'id',
            'name',
            'mobile',
            'is_active',
            'last_active_at',
        ])
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        });

    $users = $query
        ->latest('id')
        ->paginate(20)
        ->withQueryString();

    return inertia('Users/Index', [
        'users' => $users,
        'filters' => [
            'search' => $search,
        ],
    ]);
}

    public function create(): Response
    {
        $this->authorizePermission('users.create');

        return inertia('Users/Form', [
            'user' => null,
            'roles' => $this->availableRoles(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizePermission('users.create');

        $mobile = $request->input('mobile');
        if ($mobile) {
            $trashedUser = $this->findTrashedUserByMobile($mobile);

            if ($trashedUser) {
                $userTitle = $this->userTitle($trashedUser);

                return to_route('users.index')->with([
                    'message' => "کاربر «{$userTitle}» قبلاً حذف شده است.",
                    'message_type' => 'warning',
                ]);
            }
        }

        $validated = $request->validate(
            $this->rules()
        );

        $roles = $validated['roles'] ?? [];

        unset($validated['roles']);

        $user = User::create($validated);

        if (auth()->user()->can('users.assign-roles')) {
            $user->syncRoles($roles);
        }

        $userTitle = $this->userTitle($user);

        return to_route('users.index')->with([
            'message' => "کاربر «{$userTitle}» با موفقیت ایجاد شد.",
            'message_type' => 'success',
        ]);
    }

    public function show(User $user): Response
    {
        $this->authorizePermission('users.view');
        \Illuminate\Support\Facades\Gate::authorize('view', $user);

        return inertia('Users/Show', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'mobile' => $user->mobile,
                'is_active' => $user->is_active,
                'last_active_at' => $user->last_active_at,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,

                'parent' => $user->parent
                    ? [
                        'id' => $user->parent->id,
                        'name' => $user->parent->name,
                        'mobile' => $user->parent->mobile,
                    ]
                    : null,
            ],
        ]);
    }

    public function edit(User $user): Response
    {
        $this->authorizePermission('users.edit');
        \Illuminate\Support\Facades\Gate::authorize('view', $user);

        return inertia('Users/Form', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'mobile' => $user->mobile,
                'is_active' => $user->is_active,

                'roles' => $user->getRoleNames()->values(),
            ],

            'roles' => $this->availableRoles(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizePermission('users.edit');
        \Illuminate\Support\Facades\Gate::authorize('view', $user);

        $currentUser = auth()->user();

        $isSuperAdmin = $user->id === 1;
        $isSelf = $currentUser->id === $user->id;

        // فقط سوپر ادمین ID 1 اجازه تغییر شماره موبایل دارد.
        $canChangeMobile = $currentUser->id === 1;

        /*
        |--------------------------------------------------------------------------
        | Protected Super Admin
        |--------------------------------------------------------------------------
        |
        | هیچ‌کس غیر از خود ID 1 نمی‌تواند حساب ID 1 را ویرایش کند.
        |
        */

        if ($isSuperAdmin && ! $isSelf) {
            return back()->with([
                'message' => 'حساب کاربر اصلی سیستم قابل ویرایش نیست.',
                'message_type' => 'warning',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Trashed Mobile Check
        |--------------------------------------------------------------------------
        */

        $mobile = $request->input('mobile');

        if ($mobile && $canChangeMobile) {
            $trashedUser = $this->findTrashedUserByMobile(
                $mobile,
                $user
            );

            if ($trashedUser) {
                $userTitle = $this->userTitle($trashedUser);

                return to_route('users.index')->with([
                    'message' => "کاربر «{$userTitle}» قبلاً حذف شده است.",
                    'message_type' => 'warning',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            $this->rules($user)
        );

        /*
        |--------------------------------------------------------------------------
        | Mobile Protection
        |--------------------------------------------------------------------------
        |
        | اگر کاربر ID 1 نباشد، mobile هرچه در Request آمده باشد
        | از داده‌های قابل ذخیره حذف می‌شود.
        |
        */

        if (! $canChangeMobile) {
            unset($validated['mobile']);
        }

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $rolesWereSubmitted = $request->has('roles');

        $canChangeRoles =
            $currentUser->can('users.assign-roles') &&
            ! $isSelf &&
            ! $isSuperAdmin;

        $requestedRoles = [];

        if ($canChangeRoles) {
            $requestedRoles = $validated['roles'] ?? [];
        }

        unset($validated['roles']);

        /*
        |--------------------------------------------------------------------------
        | Super Admin خودش
        |--------------------------------------------------------------------------
        |
        | ID 1 فقط می‌تواند:
        | name
        | mobile
        | password
        |
        */

        if ($isSuperAdmin && $isSelf) {
            $validated = collect($validated)
                ->only([
                    'name',
                    'mobile',
                    'password',
                ])
                ->toArray();
        }

        /*
        |--------------------------------------------------------------------------
        | Self Active Protection
        |--------------------------------------------------------------------------
        */

        if (
            $isSelf &&
            array_key_exists('is_active', $validated) &&
            $validated['is_active'] === false
        ) {
            return back()->with([
                'message' => 'شما نمی‌توانید حساب کاربری خودتان را غیرفعال کنید.',
                'message_type' => 'warning',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Password
        |--------------------------------------------------------------------------
        */

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        $user->update($validated);

        if ($canChangeRoles) {
            $user->syncRoles($requestedRoles);
        }

        $userTitle = $this->userTitle($user);

        /*
        |--------------------------------------------------------------------------
        | Role Warning
        |--------------------------------------------------------------------------
        */

        if ($rolesWereSubmitted && ! $canChangeRoles) {
            return to_route('users.index')->with([
                'message' => "کاربر «{$userTitle}»با موفقیت ویرایش شد؛ اما تغییرات نقش‌ها و موبایل قابل تغییر نیستند!",
                'message_type' => 'warning',
            ]);
        }

        return to_route('users.index')->with([
            'message' => "کاربر «{$userTitle}»با موفقیت ویرایش شد و موبایل قابل تغییر نیست.",
            'message_type' => 'success',
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorizePermission('users.delete');
        \Illuminate\Support\Facades\Gate::authorize('view', $user);

        if ($user->id === 1) {
            return back()->with([
                'message' => 'حساب مدیر اصلی سیستم قابل حذف نیست.',
                'message_type' => 'warning',
            ]);
        }

        if (auth()->id() === $user->id) {
            return back()->with([
                'message' => 'شما نمی‌توانید حساب کاربری خودتان را حذف کنید.',
                'message_type' => 'warning',
            ]);
        }

        $userTitle = $this->userTitle($user);

        $user->children()->update([
            'is_active' => false,
        ]);

        $user->update([
            'is_active' => false,
        ]);

        $user->delete();

        return to_route('users.index')->with([
            'message' => "کاربر «{$userTitle}» با موفقیت حذف شد.",
            'message_type' => 'danger',
        ]);
    }

    public function trash(
        Request $request,
        ContentScopeService $contentScope
    ): Response {
        $this->authorizePermission('users.restore');

        $search = trim($request->input('search', ''));

        $query = $contentScope->applyUserScope(
            User::onlyTrashed(),
            $request->user()
        );

        $users = $query
            ->select([
                'id',
                'name',
                'mobile',
                'is_active',
                'deleted_at',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->latest('deleted_at')
            ->paginate(20)
            ->withQueryString();

        return inertia('Users/Trash', [
            'users' => $users,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function restore(User $user): RedirectResponse
    {
        $this->authorizePermission('users.restore');

        $userTitle = $this->userTitle($user);

        $user->restore();

        return to_route('users.index')->with([
            'message' => "کاربر «{$userTitle}» با موفقیت برگردانده شد.",
            'message_type' => 'success',
        ]);
    }

    public function forceDestroy(User $user): RedirectResponse
    {
        $this->authorizePermission('users.force-delete');

        $userTitle = $this->userTitle($user);

        $user->children()->delete();

        $user->forceDelete();

        return to_route('users.trash')->with([
            'message' => "کاربر «{$userTitle}» برای همیشه حذف شد.",
            'message_type' => 'danger',
        ]);
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $this->authorizePermission('users.toggle-active');
        \Illuminate\Support\Facades\Gate::authorize('view', $user);

        if ($user->id === 1) {
            return back()->with([
                'message' => 'وضعیت حساب مدیر اصلی سیستم قابل تغییر نیست.',
                'message_type' => 'warning',
            ]);
        }

        if (auth()->id() === $user->id) {
            return back()->with([
                'message' => 'شما نمی‌توانید حساب کاربری خودتان را غیرفعال کنید.',
                'message_type' => 'warning',
            ]);
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $userTitle = $this->userTitle($user);

        return back()->with([
            'message' => $user->is_active
                ? "کاربر «{$userTitle}» فعال شد."
                : "کاربر «{$userTitle}» غیرفعال شد.",

            'message_type' => $user->is_active
                ? 'success'
                : 'secondary',
        ]);
    }

    private function rules(?User $user = null): array
    {
        return [
            'name' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
            ],
            'mobile' => [
                'required',
                'string',
                'digits:11',
                'regex:/^09/',
                Rule::unique('users', 'mobile')
                    ->ignore($user?->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'regex:/^[A-Za-z0-9]+$/',
            ],

            'is_active' => [
                'boolean',
            ],

            'roles' => [
                'nullable',
                'array',
            ],

            'roles.*' => [
                'string',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ];
    }

    private function userTitle(User $user): string
    {
        return $user->name
            ? "{$user->name} - {$user->mobile}"
            : $user->mobile;
    }

    private function findTrashedUserByMobile(string $mobile, ?User $ignoreUser = null): ?User
    {
        return User::onlyTrashed()
            ->where('mobile', $mobile)
            ->when($ignoreUser, fn ($query) => $query->whereKeyNot($ignoreUser->id))
            ->first();
    }

    private function availableRoles()
    {
        return Role::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);
    }

    public function applyUserScope(
        Builder $query,
        User $actor
    ): Builder {
        if ((int) $actor->getKey() === 1) {
            return $query;
        }

        if ($actor->user_id === null) {
            return $query->where(function (Builder $query) use ($actor) {
                $query
                    ->whereKey($actor->getKey())
                    ->orWhere('user_id', $actor->getKey());
            });
        }

        $parentId = $actor->user_id;

        return $query->where(function (Builder $query) use ($parentId) {
            $query
                ->whereKey($parentId)
                ->orWhere('user_id', $parentId);
        });
    }
}
