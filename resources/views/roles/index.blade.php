@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Role Management</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage user roles and permissions</p>
        </div>
        <a href="{{ route('roles.create') }}" 
           class="mt-4 md:mt-0 px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">add</span>
            Add Role
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <p class="text-red-700 dark:text-red-300">{{ session('error') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($roles as $role)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $role->role_name }}</h3>
                    @if($role->description)
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ Str::limit($role->description, 60) }}</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 rounded-lg p-3 text-center">
                    <p class="text-2xl font-bold text-[#be9a6c] dark:text-[#be9a6c]">{{ $role->users_count }}</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Users</p>
                </div>
                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-3 text-center">
                    @if($role->role_name === 'Super Admin')
                        <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">ALL</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Full Access</p>
                    @else
                        <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $role->permissions_count }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Permissions</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('roles.show', $role) }}" 
                   class="flex-1 px-3 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white text-sm rounded-lg text-center">
                    View Details
                </a>
                <a href="{{ route('roles.edit', $role) }}" 
                   class="px-3 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    <span class="material-symbols-outlined text-sm">edit</span>
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
            <span class="material-symbols-outlined text-6xl text-gray-400 mb-4 block">admin_panel_settings</span>
            <p class="text-gray-500 dark:text-gray-400 mb-2">No roles found</p>
            <p class="text-sm text-gray-400 dark:text-gray-500">Create your first role to get started</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
