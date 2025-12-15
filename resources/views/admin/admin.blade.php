<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/admin/admin.blade.php -->
@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')

<div class="card">
    <h1 class="page-title">Welcome to Admin Dashboard</h1>
    <p style="color: #666; font-size: 16px; line-height: 1.6;">
        Manage your application's users, roles, permissions, departments, and units from here.
    </p>
    
    <div style="margin-top: 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px;">
            <h3 style="font-size: 24px; margin-bottom: 10px;">{{ $userCount ?? 0 }}</h3>
            <p>Total Users</p>
        </div>
        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 8px;">
            <h3 style="font-size: 24px; margin-bottom: 10px;">{{ $roleCount ?? 0 }}</h3>
            <p>Total Roles</p>
        </div>
        <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 8px;">
            <h3 style="font-size: 24px; margin-bottom: 10px;">{{ $departmentCount ?? 0 }}</h3>
            <p>Total Departments</p>
        </div>
        <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 20px; border-radius: 8px;">
            <h3 style="font-size: 24px; margin-bottom: 10px;">{{ $unitCount ?? 0 }}</h3>
            <p>Total Units</p>
        </div>
    </div>
</div>
@endsection