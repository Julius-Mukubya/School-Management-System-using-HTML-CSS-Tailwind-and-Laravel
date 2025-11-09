@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">My Profile</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View and manage your account information</p>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
        <p class="text-green-700 dark:text-green-300">{{ session('success') }}</p>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-8 text-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                        <span class="text-3xl font-bold">{{ strtoupper(substr($user->username, 0, 2)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold mb-1">{{ $user->username }}</h2>
                        <p class="text-blue-100">{{ $user->email }}</p>
                    </div>
                </div>
                <div>
                    @if($user->status === 'active')
                        <span class="px-4 py-2 bg-green-500 text-white rounded-full text-sm">Active</span>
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
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Account Status</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ ucfirst($user->status) }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Member Since</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $user->created_at->format('F d, Y') }}</p>
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">My Roles</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($user->roles as $role)
                        <span class="px-4 py-2 bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 rounded-lg">
                            {{ $role->role_name }}
                        </span>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">No roles assigned</p>
                    @endforelse
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">My Permissions</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @php
                        $permissions = $user->roles->pluck('permissions')->flatten()->unique('id');
                    @endphp
                    @forelse($permissions as $permission)
                        <div class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-sm">check_circle</span>
                            {{ $permission->permission_name }}
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">No permissions assigned</p>
                    @endforelse
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <a href="{{ route('profile.edit') }}" 
                   class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
