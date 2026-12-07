<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class ContentScopeService
{
    /**
     * مدیر اصلی همه کاربران را می‌بیند.
     * رئیس، خودش و اعضای مستقیمش را می‌بیند.
     * عضو، رئیس و اعضای همان مجموعه را می‌بیند.
     */
    public function usersVisibleTo(User $actor): Builder
    {
        $query = User::query();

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

    public function canAccessUser(User $actor, User $target): bool
    {
        return $this->usersVisibleTo($actor)
            ->whereKey($target->getKey())
            ->exists();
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
