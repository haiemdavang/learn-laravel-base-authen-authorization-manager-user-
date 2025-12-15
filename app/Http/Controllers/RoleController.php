<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Services\RoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function __construct(protected RoleService $roleService) {}

    public function index()
    {
        $roles = Role::with(['permissions' => function ($query) {
            $query->withPivot('active');
        }])
            ->withCount('permissions')
            ->filterRoleAccess()
            ->orderBy('level', 'asc')
            ->paginate(10);
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all();
        $canManage = Auth::check() && Auth::user()->role->level == 1;
        return view('roles.create', compact('permissions', 'canManage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'description' => 'nullable|string|max:255',
            'level' => 'required|integer|min:1|max:10',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'permission_active' => 'nullable|array',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'level' => $validated['level'],
        ]);

        $this->roleService->syncPermissions(
            $role,
            $validated['permissions'] ?? [],
            $validated['permission_active'] ?? []
        );

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        $activePermissions = $role->permissions()
            ->wherePivot('active', true)
            ->pluck('permissions.id')
            ->toArray();
        $canManage = Auth::check() && Auth::user()->role->level == 1;
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions', 'activePermissions', 'canManage'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:255',
            'level' => 'required|integer|min:1|max:10',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'permission_active' => 'nullable|array',
        ]);

        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'level' => $validated['level'],
        ]);

        $this->roleService->syncPermissions(
            $role,
            $validated['permissions'] ?? [],
            $validated['permission_active'] ?? []
        );

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
