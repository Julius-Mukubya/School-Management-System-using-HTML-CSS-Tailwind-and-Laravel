@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('timetable.index') }}" class="text-indigo-600 hover:text-indigo-700 flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Timetable
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Period Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ $timetable->subject->subject_name }}</h2>
                    <div class="flex items-center gap-4 text-indigo-100">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">calendar_today</span>
                            {{ $timetable->day_of_week }}
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">schedule</span>
                            {{ \Carbon\Carbon::parse($timetable->start_time)->format('h:i A') }} - 
                            {{ \Carbon\Carbon::parse($timetable->end_time)->format('h:i A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Class</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">
                        {{ $timetable->class->class_name }} - {{ $timetable->section->section_name }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Teacher</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">
                        {{ $timetable->teacher->first_name }} {{ $timetable->teacher->last_name }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Subject</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $timetable->subject->subject_name }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Room</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $timetable->room ?? 'Not specified' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Day</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $timetable->day_of_week }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Duration</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">
                        {{ \Carbon\Carbon::parse($timetable->start_time)->format('h:i A') }} - 
                        {{ \Carbon\Carbon::parse($timetable->end_time)->format('h:i A') }}
                    </p>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <a href="{{ route('timetable.edit', $timetable) }}" 
                   class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Period
                </a>
                <form action="{{ route('timetable.destroy', $timetable) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this period?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">delete</span>
                        Delete Period
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
