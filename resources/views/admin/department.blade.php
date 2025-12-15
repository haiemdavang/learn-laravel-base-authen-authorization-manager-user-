<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/admin/department.blade.php -->
@extends('admin.layout')

@section('title', 'Manage Departments')

@section('content')
<div class="card">
    <h1 class="page-title">Department Management</h1>
    <p style="color: #666; margin-bottom: 20px;">Manage all departments in the organization.</p>
    
    <button style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">Add New Department</button>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Name</th>
                <th style="padding: 12px; text-align: left;">Description</th>
                <th style="padding: 12px; text-align: left;">Members</th>
                <th style="padding: 12px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($departments ?? [] as $department)
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 12px;">{{ $department->id }}</td>
                <td style="padding: 12px;">{{ $department->name }}</td>
                <td style="padding: 12px;">{{ $department->description }}</td>
                <td style="padding: 12px;">{{ $department->count_member ?? 0 }}</td>
                <td style="padding: 12px;">
                    <a href="#" style="color: #667eea; text-decoration: none; margin-right: 10px;">Edit</a>
                    <a href="#" style="color: #dc3545; text-decoration: none;" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 20px; text-align: center; color: #999;">No departments found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection