<?php

namespace App\Policies;

use App\Enums\PermissionEnum;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role->level <= 2;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $manager, User $targetUser): bool
    {
        if ($manager->role->level == 1) {
            return true;
        }

        if ($manager->role->level == 2 && $manager->department_id === $targetUser->department_id) {
            return true;
        }

        return $manager->id === $targetUser->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $manager): bool
    {
        if ($manager->role->level > 2) {
            return false;
        }
        if (!$manager->hasPermission(PermissionEnum::EDIT_DATA)) {
            return false;
        }

        return true;
    }

    public function update(User $manager, User $targetUser): bool
    {
        if ($manager->id === $targetUser->id) {
            return true;
        }
        if ($manager->role->level >= $targetUser->role->level) {
            return false;
        }

        if (!$manager->hasPermission(PermissionEnum::EDIT_DATA)) {
            return false;
        }

        if ($manager->role->level == 1) {
            return true;
        }
        if ($manager->role->level == 2) {
            if ($manager->department_id !== $targetUser->department_id) {
                return false;
            }

            return $targetUser->role->level == 3;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $manager, User $targetUser): bool
    {
        if ($manager->id === $targetUser->id) {
            return false;
        }

        if ($manager->role->level >= $targetUser->role->level) {
            return false;
        }

        if (!$manager->hasPermission(PermissionEnum::EDIT_DATA)) {
            return false;
        }

        if ($manager->role->level == 1) {
            return true;
        }

        if ($manager->role->level == 2) {
            return $manager->department_id === $targetUser->department_id
                && $targetUser->role->level == 3;
        }

        return false;
    }
}
