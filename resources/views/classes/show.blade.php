@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('classes.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Classes
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Class Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-[#be9a6c] to-[#a68558] p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ $class->class_name }}</h2>
                    <p class="text-[#e8dcc8]">Class Level: {{ $class->class_numeric }}</p>
                </div>
                <div class="text-6xl font-bold opacity-30">{{ $class->class_numeric }}</div>
            </div>
        </div>

        <div class="p-8">
            @if($class->description)
            <div class="mb-6">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Description</h3>
                <p class="text-gray-800 dark:text-gray-100">{{ $class->description }}</p>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 rounded-lg p-6 text-center">
                    <p class="text-4xl font-bold text-[#be9a6c] dark:text-[#be9a6c] mb-2">{{ $studentCount }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Students</p>
                </div>
                <div class="bg-[#e6f4f4] dark:bg-[#1f5555]/20 rounded-lg p-6 text-center">
                    <p class="text-4xl font-bold text-[#3b9b9b] dark:text-[#66b3b3] mb-2">{{ $sectionCount }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Streams</p>
                </div>
                <div class="bg-[#e6f4f4] dark:bg-[#1f5555]/20 rounded-lg p-6 text-center">
                    <p class="text-4xl font-bold text-[#3b9b9b] dark:text-[#66b3b3] mb-2">{{ $class->created_at->format('Y') }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Created Year</p>
                </div>
            </div>

            @if(auth()->user()->can('classes.edit') || auth()->user()->can('classes.delete'))
            <div class="flex gap-3">
                @can('classes.edit')
                <a href="{{ route('classes.edit', $class) }}" 
                   class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Class
                </a>
                @endcan
                @can('classes.delete')
                <form action="{{ route('classes.destroy', $class) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this class? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">delete</span>
                        Delete Class
                    </button>
                </form>
                @endcan
            </div>
            @endif
        </div>
    </div>

    <!-- Streams List -->
    @if($class->sections && $class->sections->count() > 0)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Streams</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($class->sections as $section)
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-100">{{ $section->section_name }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        {{ $section->students()->count() }} students
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Students List -->
    @if($class->students->count() > 0)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Students</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Admission No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Stream</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($class->students->take(10) as $student)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                            {{ $student->admission_number }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $student->section->section_name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($student->status === 'active')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">Active</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($class->students->count() > 10)
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Showing 10 of {{ $class->students->count() }} students
            </p>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
