<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Role extends Model
{
    protected $fillable = [
        'name',
        'description',
        'level',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')
            ->withPivot('active')
            ->withTimestamps();
    }

    public function scopeFilterRoleAccess(Builder $query): void
    {
        $user = Auth::user();

        if (!$user) {
            $query->where('id', 0);
            return;
        }

        if ($user->role->level == 1) {
            return;
        }

        if ($user->role->level == 2) {
            $query->where('level', '>', $user->role->level);
        }

        if ($user->role->level >= 3) {
            $query->where('id', 0);
        }
    }

    /**
     * Scope to get assignable roles for current user
     * Used when assigning roles to other users
     */
    public function scopeAssignableRoles(Builder $query): void
    {
        $user = Auth::user();

        if (!$user) {
            $query->where('id', 0);
            return;
        }

        if ($user->role->level == 1) {
            return;
        }

        if ($user->role->level == 2) {
            $query->where('level', '>', $user->role->level);
        }

        if ($user->role->level >= 3) {
            $query->where('id', 0);
        }
    }
}
