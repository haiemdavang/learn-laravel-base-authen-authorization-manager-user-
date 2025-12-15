<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/roles/index.blade.php -->
@extends('admin.layout')

@section('title', 'Manage Roles')

@section('content')
<div class="card">
    <h1 class="page-title">Role Management</h1>
    <p style="color: #666; margin-bottom: 20px;">Manage all roles and their permissions.</p>
    
    <a href="{{ route('roles.create') }}" style="display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px;">Add New Role</a>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Name</th>
                <th style="padding: 12px; text-align: left;">Description</th>
                <th style="padding: 12px; text-align: left;">Level</th>
                <th style="padding: 12px; text-align: left;">Permissions</th>
                <th style="padding: 12px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($roles as $role)
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 12px;">{{ $role->id }}</td>
                <td style="padding: 12px;">{{ $role->name }}</td>
                <td style="padding: 12px;">{{ $role->description ?? 'N/A' }}</td>
                <td style="padding: 12px;">{{ $role->level }}</td>
                <td style="padding: 12px;">
                    @if($role->permissions->count() > 0)
                        <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                            @foreach($role->permissions as $permission)
                                <span style="background: {{ $permission->pivot->active ? '#28a745' : '#6c757d' }}; color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px; display: inline-flex; align-items: center; gap: 3px;">
                                    {{ $permission->name }}
                                    @if(!$permission->pivot->active)
                                        <span style="opacity: 0.7;">(Inactive)</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                        <div style="margin-top: 5px; font-size: 12px; color: #666;">
                            Total: {{ $role->permissions_count }}
                        </div>
                    @else
                        <span style="color: #999; font-style: italic;">No permissions</span>
                    @endif
                </td>
                <td style="padding: 12px;">
                    <a href="{{ route('roles.edit', $role) }}" style="color: #667eea; text-decoration: none; margin-right: 10px;">Edit</a>
                    <form action="{{ route('roles.destroy', $role) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: #dc3545; background: none; border: none; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 20px; text-align: center; color: #999;">No roles found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection