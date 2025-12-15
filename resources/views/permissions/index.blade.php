<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/permissions/index.blade.php -->
@extends('admin.layout')

@section('title', 'Manage Permissions')

@section('content')
<div class="card">
    <h1 class="page-title">Permission Management</h1>
    <p style="color: #666; margin-bottom: 20px;">View and manage all permissions in the system.</p>
    
    <a href="{{ route('permissions.create') }}" style="display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px;">Add New Permission</a>

    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Name</th>
                <th style="padding: 12px; text-align: left;">Description</th>
        
                <th style="padding: 12px; text-align: left;">Actions</th>
            
            </tr>
        </thead>
        <tbody>
            @forelse($permissions as $permission)
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 12px;">{{ $permission->id }}</td>
                <td style="padding: 12px;">
                    <strong>{{ $permission->name }}</strong>
                </td>
                <td style="padding: 12px;">{{ $permission->description ?? 'N/A' }}</td>
        
                <td style="padding: 12px;">
                    <a href="{{ route('permissions.edit', $permission) }}" style="color: #667eea; text-decoration: none; margin-right: 10px;">Edit</a>
                    <form action="{{ route('permissions.destroy', $permission) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: #dc3545; background: none; border: none; cursor: pointer;" onclick="return confirm('Are you sure you want to delete this permission?')">Delete</button>
                    </form>
                </td>
            
            </tr>
            @empty
            <tr>
                <td colspan="{{ $canManage ? '4' : '3' }}" style="padding: 20px; text-align: center; color: #999;">No permissions found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection