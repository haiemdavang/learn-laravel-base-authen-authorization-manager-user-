<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/staff/layout.blade.php -->
@extends('layouts.base')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff.css') }}">
@endpush

@section('title', '@yield("title") - Staff Portal')

@section('body')
    <div class="container">
        <div class="header">
            <h1>🏢 Staff Portal</h1>
            <div class="user-info">
                <span>Welcome, <strong>{{ Auth::user()->name }}</strong></span>
                <span>|</span>
                <span>Role: <strong>{{ Auth::user()->role->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        @yield('content')
    </div>
@endsection