@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('roles.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Roles
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Role Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ $role->role_name }}</h2>
                    @if($role->description)
                    <p class="text-purple-100">{{ $role->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-8">
            @if($role->role_name === 'Super Admin')
            <div class="mb-6 p-4 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900/20 dark:to-orange-900/20 border-l-4 border-yellow-500 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-3xl text-yellow-600 dark:text-yellow-400">verified</span>
                    <div>
                        <p class="font-semibold text-gray-800 dark:text-gray-100">Super Admin - Full Access</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">This role bypasses all permission checks and has unrestricted access to all features.</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 rounded-lg p-6 text-center">
                    <p class="text-4xl font-bold text-[#be9a6c] dark:text-[#be9a6c] mb-2">{{ $role->users->count() }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Users Assigned</p>
                </div>
                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-6 text-center">
                    @if($role->role_name === 'Super Admin')
                        <p class="text-4xl font-bold text-purple-600 dark:text-purple-400 mb-2">ALL</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Full Access</p>
                    @else
                        <p class="text-4xl font-bold text-purple-600 dark:text-purple-400 mb-2">{{ $role->permissions->count() }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Permissions</p>
                    @endif
                </div>
                <div class="bg-[#e6f4f4] dark:bg-[#1f5555]/20 rounded-lg p-6 text-center">
                    <p class="text-4xl font-bold text-[#3b9b9b] dark:text-[#66b3b3] mb-2">{{ $role->created_at->format('Y') }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Created Year</p>
                </div>
            </div>

            <div class="flex gap-3 mb-8">
                <a href="{{ route('roles.edit', $role) }}" 
                   class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Role
                </a>
                <form action="{{ route('roles.destroy', $role) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this role?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">delete</span>
                        Delete Role
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Permissions -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                Permissions ({{ $role->permissions->count() }})
            </h3>
        </div>
        <div class="p-6">
            @if($role->permissions->count() > 0)
                @php
                    $groupedPermissions = $role->permissions->groupBy(function($permission) {
                        return explode('.', $permission->permission_name)[0];
                    });
                @endphp
                
                <div class="space-y-6">
                    @foreach($groupedPermissions as $module => $modulePermissions)
                        <div>
                            <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3 capitalize flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm text-purple-600 dark:text-purple-400">folder</span>
                                {{ $module }} ({{ $modulePermissions->count() }})
                            </h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                @foreach($modulePermissions as $permission)
                                <div class="flex items-center gap-2 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <span class="material-symbols-outlined text-[#3b9b9b] dark:text-[#66b3b3] text-xs">check_circle</span>
                                    <span class="text-xs text-gray-700 dark:text-gray-300">{{ explode('.', $permission->permission_name)[1] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <span class="material-symbols-outlined text-4xl text-gray-400 mb-2 block">lock</span>
                    <p class="text-gray-500 dark:text-gray-400">No permissions assigned to this role</p>
                    <a href="{{ route('roles.edit', $role) }}" class="text-[#be9a6c] hover:text-[#a68558] text-sm mt-2 inline-block">
                        Add Permissions
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Users with this role -->
    @if($role->users->count() > 0)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Users with this Role</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($role->users as $user)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $user->username }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($user->status === 'active')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">Active</span>
                            @elseif($user->status === 'suspended')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">Suspended</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
