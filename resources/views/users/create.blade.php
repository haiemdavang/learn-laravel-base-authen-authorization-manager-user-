                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/users/create.blade.php -->
@extends('admin.layout')

@section('title', 'Add User')

@section('content')
<div class="card">
    <h1 class="page-title">Add New User</h1>
    
    <form method="POST" action="{{ route('users.store') }}" style="max-width: 600px;">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
            @error('name')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
            @error('email')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Password</label>
            <input type="password" name="password" required 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
            @error('password')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Confirm Password</label>
            <input type="password" name="password_confirmation" required 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Department</label>
            <select name="department_id" required id="department-select"
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
                <option value="">-- Select Department --</option>
                @foreach($departments as $department)
                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
                @endforeach
            </select>
            @error('department_id')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Unit (Optional)</label>
            <select name="unit_id" id="unit-select"
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
                <option value="">-- Select Unit --</option>
                @foreach($units as $unit)
                <option value="{{ $unit->id }}" data-department="{{ $unit->department_id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                    {{ $unit->name }}
                </option>
                @endforeach
            </select>
            @error('unit_id')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="padding: 10px; background: #e3f2fd; border-radius: 5px; margin-bottom: 20px;">
            <small style="color: #1976d2;">
                <strong>Note:</strong> New users will be automatically assigned the "Staff" role (Level 3).
            </small>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                Create User
            </button>
            <a href="{{ route('users.index') }}" style="display: inline-block; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('department-select').addEventListener('change', function() {
    const departmentId = this.value;
    const unitSelect = document.getElementById('unit-select');
    const unitOptions = unitSelect.querySelectorAll('option[data-department]');
    
    unitOptions.forEach(option => {
        if (!departmentId || option.dataset.department === departmentId) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
    
    unitSelect.value = '';
});

// Trigger on page load
document.getElementById('department-select').dispatchEvent(new Event('change'));
</script>
@endsection