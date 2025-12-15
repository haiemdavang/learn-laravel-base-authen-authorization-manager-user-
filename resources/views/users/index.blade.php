<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/users/index.blade.php -->
@extends('admin.layout')

@section('title', 'Manage Users')

@section('content')
<style>
    .pagination {
        display: flex;
        list-style: none;
        gap: 5px;
        padding: 0;
        margin: 0;
    }
    .pagination li {
        display: inline-block;
    }
    .pagination a,
    .pagination span {
        display: block;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        text-decoration: none;
        color: #667eea;
        transition: all 0.3s;
    }
    .pagination a:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    .pagination .active span {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    .pagination .disabled span {
        color: #ccc;
        cursor: not-allowed;
    }
</style>

<div class="card">
    <h1 class="page-title">User Management</h1>
    <p style="color: #666; margin-bottom: 20px;">Manage all users in the system.</p>
    
    <a href="{{ route('users.create') }}" style="display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px;">Add New User</a>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Name</th>
                <th style="padding: 12px; text-align: left;">Email</th>
                <th style="padding: 12px; text-align: left;">Role</th>
                <th style="padding: 12px; text-align: left;">Department</th>
                <th style="padding: 12px; text-align: left;">Unit</th>
                <th style="padding: 12px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 12px;">{{ $user->id }}</td>
                <td style="padding: 12px;">{{ $user->name }}</td>
                <td style="padding: 12px;">{{ $user->email }}</td>
                <td style="padding: 12px;">
                    <span style="background: #667eea; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">
                        {{ $user->role->name ?? 'N/A' }}
                    </span>
                </td>
                <td style="padding: 12px;">{{ $user->department->name ?? 'N/A' }}</td>
                <td style="padding: 12px;">{{ $user->unit->name ?? 'N/A' }}</td>
                <td style="padding: 12px;">
                    <a href="{{ route('users.edit', $user) }}" style="color: #667eea; text-decoration: none; margin-right: 10px;">Edit</a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: #dc3545; background: none; border: none; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding: 20px; text-align: center; color: #999;">No users found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
    <div style="margin-top: 20px; display: flex; justify-content: center; align-items: center;">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection