<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/layouts/auth.blade.php -->
@extends('layouts.base')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('body')
    <div class="auth-wrapper">
        <div class="auth-container">
            <h2>@yield('auth-title')</h2>
            
            @yield('auth-content')
        </div>
    </div>
@endsection