<?php

namespace App\Policies;

use App\Enums\PermissionEnum;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UnitPolicy
{
    public function viewSecret(User $user, Unit $unit): bool
    {
        return $user->canAccessUnitSecret(PermissionEnum::UNIT_READ_SECRET->name, $unit);
    }

    public function editSecret(User $user, Unit $unit): bool
    {
        return $user->canAccessUnitSecret(PermissionEnum::UNIT_EDIT_SECRET->name, $unit);
    }

    public function view(User $user, Unit $unit): bool
    {
        if ($user->role->level === 1) {
            return true;
        }
        return $unit->department_id === $user->department_id;
    }
}
