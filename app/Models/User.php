<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\PermissionEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'department_id',
        'unit_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }


    public function canAccessUnitSecret(string $permissionName, Unit $unit): bool
    {
        $hasPermission = $this->role->permissions()
            ->where('name', $permissionName)
            ->wherePivot('active', true)
            ->exists();

        if (!$hasPermission) {
            return false;
        }

        if ($this->role->level == 1) {
            return true;
        }
        if ($this->department_id == $unit->department_id) {
            return true;
        }

        return false;
    }

    public function hasPermission(PermissionEnum $permission): bool
    {
        return $this->role->permissions()
            ->where('name', $permission->value)
            ->exists();
    }

    public function canManageRole(int $roleLevel): bool
    {
        if ($this->role->level >= $roleLevel) {
            return false;
        }

        if ($roleLevel == 2) {
            return $this->hasPermission(PermissionEnum::MANAGE_MANAGER_ROLES);
        }

        if ($roleLevel == 3) {
            return $this->hasPermission(PermissionEnum::MANAGE_STAFF_ROLES);
        }

        return false;
    }


    public function scopeFilterUserAccess(Builder $query): void
    {
        $manager = Auth::user();
        if (!$manager) {
            $query->where('id', 0);
            return;
        }

        if ($manager->role->level == 1) {
            return;
        }

        if ($manager->role->level == 2) {
            $query->whereHas('role', function ($q) use ($manager) {
                $q->where('level', '>', $manager->role->level);
            })
                ->where('department_id', $manager->department_id);
        }
    }
}
