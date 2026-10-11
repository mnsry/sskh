
<?php

namespace App\Policies;

use App\Models\User;
use App\Services\ContentScopeService;

class UserPolicy
{
    public function __construct(
        private ContentScopeService $contentScope
    ) {}

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, User $target): bool
    {
        return $this->contentScope->canAccessUser($user, $target);
    }

    public function update(User $user, User $target): bool
    {
        return $this->contentScope->canAccessUser($user, $target);
    }

    public function delete(User $user, User $target): bool
    {
        if ($user->is($target) || (int) $target->id === 1) {
            return false;
        }

        return $this->contentScope->canAccessUser($user, $target);
    }

    public function restore(User $user, User $target): bool
    {
        return $this->contentScope->canAccessUser($user, $target);
    }

    public function forceDelete(User $user, User $target): bool
    {
        if ($user->is($target) || (int) $target->id === 1) {
            return false;
        }

        return $this->contentScope->canAccessUser($user, $target);
    }
}

