<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'id' => 1,
                'name' => 'Admin',
                'description' => 'Quản trị viên hệ thống (Level 1)',
                'level' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Manager',
                'description' => 'Trưởng phòng / Quản lý cấp trung (Level 2)',
                'level' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Staff',
                'description' => 'Nhân viên / Người dùng cơ bản (Level 3)',
                'level' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
