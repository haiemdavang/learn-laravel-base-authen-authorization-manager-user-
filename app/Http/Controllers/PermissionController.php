<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Enums\PermissionEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Permission::class);

        $permissions = Permission::all();
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        $this->authorize('create', Permission::class);

        $availablePermissions = PermissionEnum::toArray();
        return view('permissions.create', compact('availablePermissions'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Permission::class);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:permissions,name',
            'description' => 'nullable|string|max:255',
        ]);

        Permission::create($validated);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Permission created successfully.']);
        }

        return redirect()->route('permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    public function edit(Permission $permission)
    {
        $this->authorize('update', $permission);

        return view('permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $this->authorize('update', $permission);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:permissions,name,' . $permission->id,
            'description' => 'nullable|string|max:255',
        ]);

        $permission->update($validated);

        return redirect()->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission)
    {
        $this->authorize('delete', $permission);

        $permission->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Permission deleted successfully.']);
        }

        return redirect()->route('permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
}
