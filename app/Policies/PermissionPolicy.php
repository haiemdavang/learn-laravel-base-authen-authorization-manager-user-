<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;

class PermissionPolicy
{

    public function before(User $user, $ability)
    {
        if ($user->role->level == 1) {
            return true;
        }
    }
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Permission $permission): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Permission $permission): bool
    {
        return false;
    }

    public function delete(User $user, Permission $permission): bool
    {
        return false;
    }
}
