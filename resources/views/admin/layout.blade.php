<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/admin/layout.blade.php -->
@extends('layouts.base')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('title', '@yield("title", "Admin Dashboard")')

@section('body')
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">Admin Panel</div>
            <ul class="nav-menu">
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.index') ? 'active' : '' }}">Users</a></li>
                <li><a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.index') ? 'active' : '' }}">Roles</a></li>
                <li><a href="{{ route('permissions.index') }}" class="{{ request()->routeIs('permissions.index') ? 'active' : '' }}">Permissions</a></li>
                <li><a href="{{ route('admin.departments') }}" class="{{ request()->routeIs('admin.departments') ? 'active' : '' }}">Departments</a></li>
                <li><a href="{{ route('admin.units') }}" class="{{ request()->routeIs('admin.units') ? 'active' : '' }}">Units</a></li>
            </ul>
            <div class="nav-right">
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->name ?? 'Guest' }}</span>
                    <span class="user-role">{{ Auth::user()->role->name ?? 'No Role' }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
@endsection