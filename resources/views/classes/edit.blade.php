@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('classes.index') }}" class="text-indigo-600 hover:text-indigo-700 flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Classes
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit Class</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update class information</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('classes.update', $class) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="class_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Class Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="class_name" 
                           id="class_name" 
                           value="{{ old('class_name', $class->class_name) }}"
                           placeholder="e.g., Primary 1, Senior 1"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100"
                           required>
                    @error('class_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="class_numeric" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Class Level (Numeric) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="class_numeric" 
                           id="class_numeric" 
                           value="{{ old('class_numeric', $class->class_numeric) }}"
                           min="1"
                           max="20"
                           placeholder="e.g., 1, 2, 3"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100"
                           required>
                    @error('class_numeric')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Description
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="4"
                              placeholder="Optional description about this class"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100">{{ old('description', $class->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Update Class
                </button>
                <a href="{{ route('classes.index') }}" 
                   class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
