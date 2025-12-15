<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function paginateForIndex()
    {
        return User::with(['role', 'department', 'unit'])
            ->filterUserAccess()
            ->orderBy('id')
            ->paginate(10);
    }

    public function create(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['role_id'] = 3; // Staff mặc định

        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return $user;
    }

    public function delete(User $user): void
    {
        $user->delete();
    }
}
