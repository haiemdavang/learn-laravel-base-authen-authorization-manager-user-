<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Enums\PermissionEnum;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => PermissionEnum::READ_BASIC->value, 'description' => 'Xem dữ liệu cơ bản'],
            ['name' => PermissionEnum::EDIT_DATA->value, 'description' => 'Chỉnh sửa dữ liệu thông thường'],
            ['name' => PermissionEnum::UNIT_READ_SECRET->value, 'description' => 'Xem các trường secretInfo trong Units'],
            ['name' => PermissionEnum::UNIT_EDIT_SECRET->value, 'description' => 'Chỉnh sửa các trường secretInfo trong Units'],
            ['name' => PermissionEnum::MANAGE_MANAGER_ROLES->value, 'description' => 'Cấp/thu hồi vai trò Manager (Level 2)'],
            ['name' => PermissionEnum::MANAGE_STAFF_ROLES->value, 'description' => 'Cấp/thu hồi vai trò Staff (Level 3)'],
            ['name' => PermissionEnum::DELETE_DATA->value, 'description' => 'Xóa dữ liệu thông thường'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }
    }
}
