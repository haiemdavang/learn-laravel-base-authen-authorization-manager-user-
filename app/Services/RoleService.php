<?php

namespace App\Services;

use App\Models\Role;

class RoleService
{
    public function syncPermissions(Role $role, array $permissions = [], array $active = []): void
    {
        $syncData = [];

        foreach ($permissions as $permissionId) {
            $syncData[$permissionId] = [
                'active' => in_array($permissionId, $active),
            ];
        }

        $role->permissions()->sync($syncData);
    }
}
