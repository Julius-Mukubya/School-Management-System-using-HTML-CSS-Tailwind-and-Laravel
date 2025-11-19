@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Announcement Details</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('announcements.index') }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back
            </a>
            <a href="{{ route('announcements.edit', $announcement) }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit
            </a>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#be9a6c] to-[#a68558] p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 text-sm rounded-full bg-white/20 backdrop-blur-sm">
                        {{ ucfirst($announcement->target_audience) }}
                    </span>
                    @if($announcement->is_active)
                        <span class="px-3 py-1 text-sm rounded-full bg-[#3b9b9b]/80">
                            Active
                        </span>
                    @else
                        <span class="px-3 py-1 text-sm rounded-full bg-gray-500/80">
                            Inactive
                        </span>
                    @endif
                </div>
                <h2 class="text-3xl font-bold">{{ $announcement->title }}</h2>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="prose dark:prose-invert max-w-none mb-6">
                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $announcement->content }}</p>
                </div>

                <!-- Meta Information -->
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-[#e8dcc8] dark:bg-[#7a5f3a] rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-[#be9a6c] dark:text-[#c9a87e]">calendar_today</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Date</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $announcement->date->format('M d, Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-[#cce9e9] dark:bg-green-900 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-[#3b9b9b] dark:text-[#66b3b3]">person</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Posted By</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $announcement->postedBy->username ?? 'Admin' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-[#cce9e9] dark:bg-[#1f5555] rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-[#3b9b9b] dark:text-[#66b3b3]">group</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Target Audience</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ ucfirst($announcement->target_audience) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                @if(auth()->user()->can('announcements.edit') || auth()->user()->can('announcements.delete'))
                <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    @can('announcements.edit')
                    <a href="{{ route('announcements.edit', $announcement) }}" 
                       class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">edit</span>
                        Edit
                    </a>
                    @endcan
                    @can('announcements.delete')
                    <form action="{{ route('announcements.destroy', $announcement) }}" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">delete</span>
                            Delete
                        </button>
                    </form>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
