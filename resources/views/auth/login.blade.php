<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/auth/login.blade.php -->
@extends('layouts.auth')

@section('title', 'Login')
@section('auth-title', 'Login')

@section('auth-content')
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" 
            value="{{ old('email', 'admin@company.com') }}"
             required autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
            value="{{ old('password', '12345678') }}" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="remember-me">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember Me</label>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>
    <div class="links">
        <a href="{{ url('/') }}">Back to Welcome</a>
        <span>|</span>
        <a href="{{ route('register') }}">Register</a>
    </div>
@endsection