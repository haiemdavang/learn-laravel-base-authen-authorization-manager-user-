<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }

    /**
     * Scope to filter permissions based on current user's level
     * Only Admin (level 1) can see and manage permissions
     */
    public function scopeFilterPermissionAccess(Builder $query): void
    {
        $user = Auth::user();

        if (!$user) {
            $query->where('id', 0);
            return;
        }
        if ($user->role->level !== 1) {
            $query->where('id', 0);
        }
    }
}
