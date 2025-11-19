@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Classes</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage school classes and streams</p>
        </div>
        @can('classes.create')
        <a href="{{ route('classes.create') }}" 
           class="mt-4 md:mt-0 px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">add</span>
            Add Class
        </a>
        @endcan
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <p class="text-red-700 dark:text-red-300">{{ session('error') }}</p>
    </div>
    @endif

    <!-- Classes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $class)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow overflow-hidden">
            <div class="bg-gradient-to-r from-[#be9a6c] to-[#a68558] p-6 text-white">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-2xl font-bold">{{ $class->class_name }}</h3>
                    <span class="text-4xl font-bold opacity-50">{{ $class->class_numeric }}</span>
                </div>
            </div>
            <div class="p-6">
                @if($class->description)
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                    {{ Str::limit($class->description, 80) }}
                </p>
                @endif
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="rounded-lg p-3 text-center border border-gray-200 dark:border-gray-700">
                        <p class="text-2xl font-bold text-[#be9a6c] dark:text-[#be9a6c]">{{ $class->students_count }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Students</p>
                    </div>
                    <div class="rounded-lg p-3 text-center border border-gray-200 dark:border-gray-700">
                        <p class="text-2xl font-bold text-[#3b9b9b] dark:text-[#66b3b3]">{{ $class->sections_count }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Streams</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('classes.show', $class) }}" 
                       class="flex-1 px-3 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white text-sm rounded-lg text-center">
                        View Details
                    </a>
                    @can('classes.edit')
                    <a href="{{ route('classes.edit', $class) }}" 
                       class="px-3 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-sm">edit</span>
                    </a>
                    @endcan
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
            <span class="material-symbols-outlined text-6xl text-gray-400 mb-4 block">school</span>
            <p class="text-gray-500 dark:text-gray-400 mb-2">No classes found</p>
            <p class="text-sm text-gray-400 dark:text-gray-500">Create your first class to get started</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
