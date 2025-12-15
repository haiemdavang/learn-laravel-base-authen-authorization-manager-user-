<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/admin/unit.blade.php -->
@extends('admin.layout')

@section('title', 'Manage Units')

@section('content')
<div class="card">
    <h1 class="page-title">Unit Management</h1>
    <p style="color: #666; margin-bottom: 20px;">Manage all units within departments.</p>
    
    <button style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">Add New Unit</button>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Name</th>
                <th style="padding: 12px; text-align: left;">Department</th>
                <th style="padding: 12px; text-align: left;">Secret Table</th>
                <th style="padding: 12px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($units ?? [] as $unit)
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 12px;">{{ $unit->id }}</td>
                <td style="padding: 12px;">{{ $unit->name }}</td>
                <td style="padding: 12px;">{{ $unit->department->name ?? 'N/A' }}</td>
                <td style="padding: 12px;">{{ $unit->secret_table }}</td>
                <td style="padding: 12px;">
                    <a href="#" style="color: #667eea; text-decoration: none; margin-right: 10px;">Edit</a>
                    <a href="#" style="color: #dc3545; text-decoration: none;" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 20px; text-align: center; color: #999;">No units found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection