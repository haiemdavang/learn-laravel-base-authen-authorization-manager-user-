<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = [
        'name',
        'secret_table',
        'department_id',
        'secret_info1',
        'secret_info2',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function scopeAccessibleBy($query, User $user)
    {
        if ($user->role->level !== 1) {
            $query->where('department_id', $user->department_id);
        }
    }
}
