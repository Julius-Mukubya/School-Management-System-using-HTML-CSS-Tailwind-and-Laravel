@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('roles.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Roles
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit Role: {{ $role->role_name }}</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update role information and permissions</p>
    </div>

    @if($role->role_name === 'Super Admin')
    <div class="mb-6 p-4 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900/20 dark:to-orange-900/20 border-l-4 border-yellow-500 rounded-lg">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-2xl text-yellow-600 dark:text-yellow-400">info</span>
            <div>
                <p class="font-semibold text-gray-800 dark:text-gray-100">Super Admin Role</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">This role automatically has full access to all features. Permission assignments are for reference only.</p>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="role_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Role Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="role_name" 
                           id="role_name" 
                           value="{{ old('role_name', $role->role_name) }}"
                           placeholder="e.g., Teacher, Administrator"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100"
                           required>
                    @error('role_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Description
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="3"
                              placeholder="Optional description of this role"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">{{ old('description', $role->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Permissions
                            </label>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                <span id="selectedCount">{{ count($rolePermissions) }}</span> of {{ $permissions->count() }} selected
                            </p>
                        </div>
                        @if(!$permissions->isEmpty())
                        <div class="flex gap-2">
                            <button type="button" onclick="selectAllPermissions()" 
                                    class="text-xs px-3 py-1 bg-[#cce9e9] hover:bg-green-200 dark:bg-[#1f5555]/30 dark:hover:bg-green-900/50 text-[#2d7a7a] dark:text-[#66b3b3] rounded">
                                Select All
                            </button>
                            <button type="button" onclick="deselectAllPermissions()" 
                                    class="text-xs px-3 py-1 bg-red-100 hover:bg-red-200 dark:bg-red-900/30 dark:hover:bg-red-900/50 text-red-700 dark:text-red-300 rounded">
                                Deselect All
                            </button>
                        </div>
                        @endif
                    </div>
                    
                    @if($permissions->isEmpty())
                        <div class="p-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg text-center">
                            <span class="material-symbols-outlined text-4xl text-yellow-600 dark:text-yellow-400 mb-2 block">warning</span>
                            <p class="text-yellow-800 dark:text-yellow-300 font-medium mb-2">No Permissions Available</p>
                            <p class="text-sm text-yellow-700 dark:text-yellow-400 mb-3">You need to seed permissions first.</p>
                            <code class="text-xs bg-yellow-100 dark:bg-yellow-900/40 px-3 py-1 rounded">php artisan db:seed --class=PermissionSeeder</code>
                        </div>
                    @else
                        @php
                            $groupedPermissions = $permissions->groupBy(function($permission) {
                                return explode('.', $permission->permission_name)[0];
                            });
                        @endphp
                        
                        <div class="space-y-4 max-h-96 overflow-y-auto border border-gray-300 dark:border-gray-600 rounded-lg p-4">
                            @foreach($groupedPermissions as $module => $modulePermissions)
                                <div class="border-b border-gray-200 dark:border-gray-700 pb-3 last:border-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-700 dark:text-gray-300 capitalize flex items-center gap-2">
                                            <span class="material-symbols-outlined text-sm">folder</span>
                                            {{ $module }} ({{ $modulePermissions->count() }})
                                        </h4>
                                        <button type="button" 
                                                onclick="toggleModulePermissions('{{ $module }}')" 
                                                class="text-xs px-2 py-1 text-[#be9a6c] hover:text-[#a68558] dark:text-[#be9a6c]">
                                            Toggle All
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2" data-module="{{ $module }}">
                                        @foreach($modulePermissions as $permission)
                                        <label class="flex items-center gap-2 p-2 border border-gray-200 dark:border-gray-700 rounded hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition">
                                            <input type="checkbox" 
                                                   name="permissions[]" 
                                                   value="{{ $permission->id }}"
                                                   {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                                   class="permission-checkbox rounded text-[#be9a6c] focus:ring-[#be9a6c]">
                                            <span class="text-xs text-gray-700 dark:text-gray-300">{{ explode('.', $permission->permission_name)[1] }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    @error('permissions')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" 
                        class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Update Role
                </button>
                <a href="{{ route('roles.index') }}" 
                   class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateSelectedCount() {
        const total = document.querySelectorAll('.permission-checkbox').length;
        const checked = document.querySelectorAll('.permission-checkbox:checked').length;
        const counter = document.getElementById('selectedCount');
        if (counter) {
            counter.textContent = checked;
        }
    }

    function selectAllPermissions() {
        document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
            checkbox.checked = true;
        });
        updateSelectedCount();
    }

    function deselectAllPermissions() {
        document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
        updateSelectedCount();
    }

    function toggleModulePermissions(module) {
        const moduleDiv = document.querySelector(`[data-module="${module}"]`);
        const checkboxes = moduleDiv.querySelectorAll('.permission-checkbox');
        const allChecked = Array.from(checkboxes).every(cb => cb.checked);
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = !allChecked;
        });
        updateSelectedCount();
    }

    // Add event listeners to all checkboxes to update count
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedCount);
        });
    });
</script>
@endpush
@endsection
