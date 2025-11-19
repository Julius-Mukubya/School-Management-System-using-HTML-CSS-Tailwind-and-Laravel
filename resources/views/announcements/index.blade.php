@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Announcements</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage school announcements and notices</p>
        </div>
        @can('announcements.create')
        <div class="mt-4 md:mt-0">
            <a href="{{ route('announcements.create') }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">add</span>
                New Announcement
            </a>
        </div>
        @endcan
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Audience</label>
                <select name="audience" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All</option>
                    <option value="all" {{ request('audience') == 'all' ? 'selected' : '' }}>Everyone</option>
                    <option value="students" {{ request('audience') == 'students' ? 'selected' : '' }}>Students</option>
                    <option value="teachers" {{ request('audience') == 'teachers' ? 'selected' : '' }}>Teachers</option>
                    <option value="parents" {{ request('audience') == 'parents' ? 'selected' : '' }}>Parents</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg">
                    Filter
                </button>
                <a href="{{ route('announcements.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Announcements Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($announcements as $announcement)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow">
            <div class="p-6">
                <div class="flex items-start justify-between mb-3">
                    <span class="px-3 py-1 text-xs rounded-full 
                        @if($announcement->target_audience == 'all') bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                        @elseif($announcement->target_audience == 'students') bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]
                        @elseif($announcement->target_audience == 'teachers') bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                        @else bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300
                        @endif">
                        {{ ucfirst($announcement->target_audience) }}
                    </span>
                    @if($announcement->is_active)
                        <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                            Active
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                            Inactive
                        </span>
                    @endif
                </div>

                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    {{ $announcement->title }}
                </h3>

                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                    {{ Str::limit($announcement->content, 150) }}
                </p>

                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-4">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">calendar_today</span>
                        {{ $announcement->date->format('M d, Y') }}
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">person</span>
                        {{ $announcement->postedBy->username ?? 'Admin' }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('announcements.show', $announcement) }}" 
                       class="flex-1 px-3 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white text-sm rounded-lg text-center">
                        View Details
                    </a>
                    @can('announcements.edit')
                    <a href="{{ route('announcements.edit', $announcement) }}" 
                       class="px-3 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-sm">edit</span>
                    </a>
                    @endcan
                    @can('announcements.delete')
                    <form action="{{ route('announcements.destroy', $announcement) }}" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 border border-red-300 dark:border-red-600 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20">
                            <span class="material-symbols-outlined text-sm">delete</span>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
            <span class="material-symbols-outlined text-6xl text-gray-400 mb-4 block">campaign</span>
            <p class="text-gray-500 dark:text-gray-400 mb-2">No announcements found</p>
            <p class="text-sm text-gray-400 dark:text-gray-500">Create your first announcement to get started</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($announcements->hasPages())
    <div class="mt-6">
        {{ $announcements->links() }}
    </div>
    @endif
</div>
@endsection
