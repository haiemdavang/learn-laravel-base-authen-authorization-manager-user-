<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/permissions/edit.blade.php -->
@extends('admin.layout')

@section('title', 'Edit Permission')

@section('content')
<div class="card">
    <h1 class="page-title">Edit Permission</h1>
    
    <form method="POST" action="{{ route('permissions.update', $permission) }}" style="max-width: 600px;">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Permission Name</label>
            <input type="text" name="name" value="{{ old('name', $permission->name) }}" required 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
            @error('name')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Description</label>
            <textarea name="description" rows="4" 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">{{ old('description', $permission->description) }}</textarea>
            @error('description')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                Update Permission
            </button>
            <a href="{{ route('permissions.index') }}" style="display: inline-block; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection