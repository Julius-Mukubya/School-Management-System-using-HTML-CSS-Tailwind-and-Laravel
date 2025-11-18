@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Users
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">User Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-[#be9a6c] to-[#a68558] p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ $user->username }}</h2>
                    <p class="text-[#e8dcc8]">{{ $user->email }}</p>
                </div>
                <div>
                    @if($user->status === 'active')
                        <span class="px-4 py-2 bg-[#3b9b9b] text-white rounded-full text-sm">Active</span>
                    @elseif($user->status === 'suspended')
                        <span class="px-4 py-2 bg-red-500 text-white rounded-full text-sm">Suspended</span>
                    @else
                        <span class="px-4 py-2 bg-gray-500 text-white rounded-full text-sm">Inactive</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Username</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $user->username }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Email</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $user->email }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Status</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ ucfirst($user->status) }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Created</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $user->created_at->format('F d, Y') }}</p>
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Assigned Roles</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($user->roles as $role)
                        <span class="px-4 py-2 bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#be9a6c] rounded-lg">
                            {{ $role->role_name }}
                        </span>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">No roles assigned</p>
                    @endforelse
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Permissions</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @php
                        $permissions = $user->roles->pluck('permissions')->flatten()->unique('id');
                    @endphp
                    @forelse($permissions as $permission)
                        <div class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <span class="material-symbols-outlined text-[#3b9b9b] dark:text-[#66b3b3] text-sm">check_circle</span>
                            {{ $permission->permission_name }}
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">No permissions assigned</p>
                    @endforelse
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <a href="{{ route('users.edit', $user) }}" 
                   class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit User
                </a>
                @if($user->id !== auth()->id())
                <form action="{{ route('users.destroy', $user) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">delete</span>
                        Delete User
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
