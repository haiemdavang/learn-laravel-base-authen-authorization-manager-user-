<?php

namespace App\Enums;

enum PermissionEnum: string
{
    case ADMIN_PAGE_ACCESS = 'ADMIN_PAGE_ACCESS';
    case MANAGE_MANAGER_ROLES = 'MANAGE_MANAGER_ROLES';
    case MANAGE_STAFF_ROLES = 'MANAGE_STAFF_ROLES';
    case UNIT_READ_SECRET = 'UNIT_READ_SECRET';
    case UNIT_EDIT_SECRET = 'UNIT_EDIT_SECRET';
    case EDIT_DATA = 'EDIT_DATA';

    public function description(): string
    {
        return match ($this) {
            self::ADMIN_PAGE_ACCESS => 'Truy cập trang quản trị',
            self::MANAGE_MANAGER_ROLES => 'Cấp/thu hồi vai trò Manager (Level 2)',
            self::MANAGE_STAFF_ROLES => 'Cấp/thu hồi vai trò Staff (Level 3)',
            self::UNIT_READ_SECRET => 'Xem các trường secretInfo trong Units',
            self::UNIT_EDIT_SECRET => 'Chỉnh sửa các trường secretInfo trong Units',
            self::EDIT_DATA => 'Chỉnh sửa dữ liệu chung trong hệ thống',
        };
    }

    public static function all(): array
    {
        return [
            self::ADMIN_PAGE_ACCESS,
            self::MANAGE_MANAGER_ROLES,
            self::MANAGE_STAFF_ROLES,
            self::UNIT_READ_SECRET,
            self::UNIT_EDIT_SECRET,
            self::EDIT_DATA,
        ];
    }

    public static function toArray(): array
    {
        return array_map(fn($case) => [
            'name' => $case->value,
            'description' => $case->description(),
        ], self::all());
    }
}
