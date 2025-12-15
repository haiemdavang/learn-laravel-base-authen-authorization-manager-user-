<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/roles/edit.blade.php -->
@extends('admin.layout')

@section('title', 'Edit Role')

@section('content')
<div class="card">
    <h1 class="page-title">Edit Role</h1>
    
    <form method="POST" action="{{ route('roles.update', $role) }}" style="max-width: 800px;">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Role Name</label>
            <input type="text" name="name" value="{{ old('name', $role->name) }}" required 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
            @error('name')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Description</label>
            <textarea name="description" rows="3" 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">{{ old('description', $role->description) }}</textarea>
            @error('description')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #555; font-weight: bold;">Level</label>
            <input type="number" name="level" value="{{ old('level', $role->level) }}" min="1" max="10" required 
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
            @error('level')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <label style="color: #555; font-weight: bold;">Permissions</label>
                @if($canManage)
                <button type="button" onclick="showAddPermissionModal()" style="padding: 6px 12px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">
                    + Add Permission
                </button>
                @endif
            </div>
            <div id="permissions-container" style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; max-height: 300px; overflow-y: auto;">
                @forelse($role->permissions as $permission)
                <div style="margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="flex: 1;">
                            <strong>{{ $permission->name }}</strong>
                            @if($permission->description)
                            <br><small style="color: #777;">{{ $permission->description }}</small>
                            @endif
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-left: 15px;">
                            <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal; white-space: nowrap;">
                                <input type="checkbox" name="permission_active[]" value="{{ $permission->id }}"
                                    {{ in_array($permission->id, old('permission_active', $activePermissions)) ? 'checked' : '' }}
                                    style="margin-right: 5px; width: auto;">
                                <span style="color: #555; font-size: 13px;">Active</span>
                            </label>
                            @if($canManage)
                            <button type="button" onclick="removePermissionFromRole(this, {{ $permission->id }})" style="padding: 4px 8px; background: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 11px;">
                                Remove
                            </button>
                            @endif
                        </div>
                    </div>
                    <input type="hidden" name="permissions[]" value="{{ $permission->id }}">
                </div>
                @empty
                <p style="color: #999; text-align: center;">No permissions added to this role yet</p>
                @endforelse
            </div>
            @error('permissions')
                <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                Update Role
            </button>
            <a href="{{ route('roles.index') }}" style="display: inline-block; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                Cancel
            </a>
        </div>
    </form>
</div>

@if($canManage)
<!-- Add Permission Modal -->
<div id="addPermissionModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 8px; width: 600px; max-width: 90%; max-height: 80vh; overflow-y: auto;">
        <h3 style="margin-top: 0; margin-bottom: 20px;">Add Permissions to Role</h3>
        <div id="availablePermissionsList">
            <!-- Will be populated by JavaScript -->
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd;">
            <button type="button" onclick="closeAddPermissionModal()" style="padding: 8px 16px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">Close</button>
        </div>
    </div>
</div>

<script>
const allPermissions = @json($permissions);
let addedPermissionIds = new Set();

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateAddedPermissions();
});

function updateAddedPermissions() {
    addedPermissionIds.clear();
    document.querySelectorAll('input[name="permissions[]"]').forEach(input => {
        addedPermissionIds.add(parseInt(input.value));
    });
}

function showAddPermissionModal() {
    updateAddedPermissions();
    const availablePermissions = allPermissions.filter(p => !addedPermissionIds.has(p.id));
    
    const listHtml = availablePermissions.length > 0 
        ? availablePermissions.map(permission => `
            <div style="padding: 12px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px; background: #f8f9fa;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong>${permission.name}</strong>
                        ${permission.description ? `<br><small style="color: #777;">${permission.description}</small>` : ''}
                    </div>
                    <button type="button" onclick="addPermissionToRole(${permission.id}, '${permission.name}', '${permission.description || ''}')" 
                        style="padding: 6px 12px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">
                        + Add
                    </button>
                </div>
            </div>
        `).join('')
        : '<p style="text-align: center; color: #999; padding: 20px;">All permissions have been added to this role.</p>';
    
    document.getElementById('availablePermissionsList').innerHTML = listHtml;
    document.getElementById('addPermissionModal').style.display = 'flex';
}

function closeAddPermissionModal() {
    document.getElementById('addPermissionModal').style.display = 'none';
}

function addPermissionToRole(id, name, description) {
    const container = document.getElementById('permissions-container');
    
    // Check if already exists
    if (addedPermissionIds.has(id)) {
        alert('Permission already added');
        return;
    }
    
    // Create new permission element
    const permissionHtml = `
        <div style="margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="flex: 1;">
                    <strong>${name}</strong>
                    ${description ? `<br><small style="color: #777;">${description}</small>` : ''}
                </div>
                <div style="display: flex; align-items: center; gap: 10px; margin-left: 15px;">
                    <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal; white-space: nowrap;">
                        <input type="checkbox" name="permission_active[]" value="${id}" checked
                            style="margin-right: 5px; width: auto;">
                        <span style="color: #555; font-size: 13px;">Active</span>
                    </label>
                    ${@json($canManage) ? `
                    <button type="button" onclick="removePermissionFromRole(this, ${id})" 
                        style="padding: 4px 8px; background: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 11px;">
                        Remove
                    </button>
                    ` : ''}
                </div>
            </div>
            <input type="hidden" name="permissions[]" value="${id}">
        </div>
    `;
    
    // Remove "No permissions" message if exists
    const noPermMsg = container.querySelector('p');
    if (noPermMsg) {
        noPermMsg.remove();
    }
    
    container.insertAdjacentHTML('beforeend', permissionHtml);
    addedPermissionIds.add(id);
    
    // Refresh modal
    showAddPermissionModal();
}

function removePermissionFromRole(button, id) {
    if (confirm('Remove this permission from the role?')) {
        button.closest('div[style*="margin-bottom: 10px"]').remove();
        addedPermissionIds.delete(id);
        
        // Show "No permissions" if empty
        const container = document.getElementById('permissions-container');
        if (container.children.length === 0) {
            container.innerHTML = '<p style="color: #999; text-align: center;">No permissions available</p>';
        }
    }
}
</script>
@endif
@endsection