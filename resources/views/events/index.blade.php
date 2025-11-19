@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">School Events</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage and track school events</p>
        </div>
        @can('events.create')
        <a href="{{ route('events.create') }}" 
           class="mt-4 md:mt-0 px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">add</span>
            Create Event
        </a>
        @endcan
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Events Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($events as $event)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow overflow-hidden">
            <div class="bg-gradient-to-r from-[#3b9b9b] to-[#2d7a7a] p-4 text-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-3xl font-bold">{{ $event->date->format('d') }}</span>
                    <span class="text-sm">{{ $event->date->format('M Y') }}</span>
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    {{ $event->event_name }}
                </h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">
                    {{ Str::limit($event->description, 100) }}
                </p>
                <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-4">
                    <span class="material-symbols-outlined text-sm">location_on</span>
                    {{ $event->location }}
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('events.show', $event) }}" 
                       class="flex-1 px-3 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white text-sm rounded-lg text-center">
                        View Details
                    </a>
                    @can('events.edit')
                    <a href="{{ route('events.edit', $event) }}" 
                       class="px-3 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-sm">edit</span>
                    </a>
                    @endcan
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
            <span class="material-symbols-outlined text-6xl text-gray-400 mb-4 block">event</span>
            <p class="text-gray-500 dark:text-gray-400 mb-2">No events found</p>
            <p class="text-sm text-gray-400 dark:text-gray-500">Create your first event to get started</p>
        </div>
        @endforelse
    </div>

    @if($events->hasPages())
    <div class="mt-6">
        {{ $events->links() }}
    </div>
    @endif
</div>
@endsection
