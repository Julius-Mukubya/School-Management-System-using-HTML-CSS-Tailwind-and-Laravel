@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('events.index') }}" class="text-purple-600 hover:text-purple-700 flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Events
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Event Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ $event->event_name }}</h2>
                    <div class="flex items-center gap-4 text-purple-100">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">calendar_today</span>
                            {{ $event->date->format('F d, Y') }}
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">location_on</span>
                            {{ $event->location }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Description</h3>
                <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $event->description }}</p>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Event Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Created By</p>
                        <p class="text-gray-800 dark:text-gray-100">{{ $event->createdBy->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Created On</p>
                        <p class="text-gray-800 dark:text-gray-100">{{ $event->created_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <a href="{{ route('events.edit', $event) }}" 
                   class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Event
                </a>
                <form action="{{ route('events.destroy', $event) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this event?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">delete</span>
                        Delete Event
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
