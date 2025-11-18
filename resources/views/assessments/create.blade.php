@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Create Assessment</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Add a new exam, test, or assignment</p>
        </div>
        <a href="{{ route('assessments.index') }}" 
           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Error Messages -->
    @if(session('error'))
    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <p class="text-red-700 dark:text-red-300">{{ session('error') }}</p>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <p class="text-red-700 dark:text-red-300 font-semibold mb-2">Please fix the following errors:</p>
        <ul class="list-disc list-inside text-red-700 dark:text-red-300">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form -->
    <form action="{{ route('assessments.store') }}" method="POST">
        @csrf

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Assessment Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Assessment Name *
                    </label>
                    <input type="text" 
                           name="assessment_name" 
                           value="{{ old('assessment_name') }}"
                           placeholder="e.g., Mathematics Mid-Term 2025"
                           required
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">
                </div>

                <!-- Assessment Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Assessment Type *
                    </label>
                    <select name="assessment_type" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">
                        <option value="">Select Type</option>
                        <option value="Exam" {{ old('assessment_type') == 'Exam' ? 'selected' : '' }}>Exam</option>
                        <option value="Test" {{ old('assessment_type') == 'Test' ? 'selected' : '' }}>Test</option>
                        <option value="Quiz" {{ old('assessment_type') == 'Quiz' ? 'selected' : '' }}>Quiz</option>
                        <option value="Assignment" {{ old('assessment_type') == 'Assignment' ? 'selected' : '' }}>Assignment</option>
                        <option value="Project" {{ old('assessment_type') == 'Project' ? 'selected' : '' }}>Project</option>
                        <option value="Practical" {{ old('assessment_type') == 'Practical' ? 'selected' : '' }}>Practical</option>
                    </select>
                </div>

                <!-- Class -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Class *
                    </label>
                    <select name="class_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Subject -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Subject *
                    </label>
                    <select name="subject_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->subject_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Term -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Term *
                    </label>
                    <select name="term_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">
                        <option value="">Select Term</option>
                        @foreach($terms as $term)
                            <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
                                {{ $term->term_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Maximum Marks -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Maximum Marks *
                    </label>
                    <input type="number" 
                           name="max_marks" 
                           value="{{ old('max_marks', 100) }}"
                           min="1"
                           step="0.01"
                           required
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Assessment Date *
                    </label>
                    <input type="date" 
                           name="date" 
                           value="{{ old('date', date('Y-m-d')) }}"
                           required
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('assessments.index') }}" 
                   class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Create Assessment
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
