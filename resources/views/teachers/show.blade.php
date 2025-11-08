@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                {{ $teacher->first_name }} {{ $teacher->last_name }}
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                Employee ID: {{ $teacher->employee_id }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('teachers.index') }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back
            </a>
            @can('teachers.edit')
            <a href="{{ route('teachers.edit', $teacher) }}" 
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit
            </a>
            @endcan
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
        <p class="text-green-700 dark:text-green-300">{{ session('success') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Teacher Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex flex-col items-center">
                    <div class="w-24 h-24 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center mb-4">
                        <span class="text-4xl text-green-600 dark:text-green-300 font-bold">
                            {{ substr($teacher->first_name, 0, 1) }}{{ substr($teacher->last_name, 0, 1) }}
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">
                        {{ $teacher->first_name }} {{ $teacher->last_name }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $teacher->employee_id }}
                    </p>
                    <div class="mt-3">
                        @if($teacher->status == 'active')
                            <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                Active
                            </span>
                        @elseif($teacher->status == 'inactive')
                            <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                Inactive
                            </span>
                        @else
                            <span class="px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                {{ ucfirst($teacher->status) }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Personal Information</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Date of Birth</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->date_of_birth->format('M d, Y') }}
                            ({{ $teacher->date_of_birth->age }} years)
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Phone</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->phone }}
                        </p>
                    </div>
                    @if($teacher->address)
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Address</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->address }}
                        </p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Hire Date</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->hire_date->format('M d, Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Professional Information</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Qualification</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->qualification }}
                        </p>
                    </div>
                    @if($teacher->specialization)
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Specialization</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->specialization }}
                        </p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Years of Service</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $stats['years_of_service'] }} years
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Statistics & Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Classes Taught</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-1">
                        {{ $stats['classes_taught'] }}
                    </h3>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Subjects</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-1">
                        {{ $stats['subjects_taught'] }}
                    </h3>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                    <h3 class="text-2xl font-bold text-purple-600 mt-1">
                        {{ $stats['total_students'] }}
                    </h3>
                </div>
            </div>

            <!-- Class Assignments -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-100">Class Assignments</h4>
                </div>
                <div class="p-6">
                    @forelse($teacher->classAssignments as $assignment)
                    <div class="mb-4 pb-4 border-b border-gray-200 dark:border-gray-700 last:border-0">
                        <div class="flex items-start justify-between">
                            <div>
                                <h5 class="font-medium text-gray-800 dark:text-gray-100">
                                    {{ $assignment->subject->subject_name }}
                                </h5>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ $assignment->class->class_name }} - Section {{ $assignment->section->section_name }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $assignment->academicYear->year_name }} | {{ $assignment->term->term_name }}
                                </p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                Active
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                        <span class="material-symbols-outlined text-4xl mb-2">assignment</span>
                        <p>No class assignments yet</p>
                        <p class="text-sm mt-1">Assign this teacher to classes and subjects</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Account Information (if user exists) -->
            @if($teacher->user)
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Account Information</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Username</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->user->username }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->user->email }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Role</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $teacher->user->roles->first()->role_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Account Status</p>
                        @if($teacher->user->status == 'active')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                Active
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                {{ ucfirst($teacher->user->status) }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection