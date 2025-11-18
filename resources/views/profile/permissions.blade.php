@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">My Permissions</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">View your role and assigned permissions</p>
        </div>

        <!-- Role Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Your Role</h3>
            <div class="flex items-center gap-4">
                @if(auth()->user()->roles->first())
                    <span class="px-4 py-2 text-sm font-semibold rounded-lg 
                        @if(auth()->user()->hasRole('Super Admin')) bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300
                        @elseif(auth()->user()->hasRole('Admin')) bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]
                        @elseif(auth()->user()->hasRole('Teacher')) bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                        @elseif(auth()->user()->hasRole('Student')) bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                        @elseif(auth()->user()->hasRole('Bursar')) bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300
                        @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                        @endif">
                        <span class="material-symbols-outlined text-sm align-middle">badge</span>
                        {{ auth()->user()->roles->first()->role_name }}
                    </span>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ auth()->user()->roles->first()->description }}
                    </p>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400">No role assigned</p>
                @endif
            </div>
        </div>

        <!-- Permissions Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                Your Permissions ({{ auth()->user()->getAllPermissions()->count() }})
            </h3>
            
            @php
                $permissions = auth()->user()->getAllPermissions();
                $groupedPermissions = $permissions->groupBy(function($permission) {
                    return explode('.', $permission->permission_name)[0];
                });
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($groupedPermissions as $module => $perms)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                        <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-2 capitalize">
                            <span class="material-symbols-outlined text-sm align-middle">folder</span>
                            {{ $module }}
                        </h4>
                        <ul class="space-y-1">
                            @foreach($perms as $permission)
                                <li class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-xs text-[#3b9b9b]">check_circle</span>
                                    {{ $permission->description }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            @if($permissions->isEmpty())
                <div class="text-center py-8">
                    <span class="material-symbols-outlined text-4xl text-gray-400">lock</span>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">No permissions assigned</p>
                </div>
            @endif
        </div>

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('profile.show') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to Profile
            </a>
        </div>
    </div>
</div>
@endsection
