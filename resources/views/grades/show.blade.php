@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Grade Details</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View student grade information</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('grades.index') }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back
            </a>
            <a href="{{ route('grades.edit', $grade) }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Student Info -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Student Information</h3>
                <div class="flex flex-col items-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center mb-3">
                        <span class="text-2xl text-[#be9a6c] dark:text-[#c9a87e] font-bold">
                            {{ substr($grade->student->first_name, 0, 1) }}{{ substr($grade->student->last_name, 0, 1) }}
                        </span>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                        {{ $grade->student->first_name }} {{ $grade->student->last_name }}
                    </h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $grade->student->admission_number }}
                    </p>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Class:</span>
                        <span class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->student->class->class_name ?? 'N/A' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Stream:</span>
                        <span class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->student->section->section_name ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Assessment Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mt-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Assessment Details</h3>
                <div class="space-y-2 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Assessment:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->assessment_name ?? $grade->assessment->assessment_type }}
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Type:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->assessment_type }}
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Subject:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->subject->subject_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Term:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->term->term_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Maximum Marks:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->max_marks }}
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Date:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->date->format('M d, Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade Details -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-6">Performance</h3>

                <!-- Score Card -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044] rounded-lg p-4 text-center">
                        <p class="text-sm text-[#be9a6c] dark:text-[#be9a6c] mb-1">Marks Obtained</p>
                        <p class="text-3xl font-bold text-[#a68558] dark:text-[#c9a87e]">
                            {{ $grade->marks_obtained }}
                        </p>
                        <p class="text-xs text-[#be9a6c] dark:text-[#be9a6c] mt-1">
                            out of {{ $grade->assessment->max_marks }}
                        </p>
                    </div>

                    <div class="bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg p-4 text-center">
                        <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3] mb-1">Grade</p>
                        <p class="text-3xl font-bold text-[#2d7a7a] dark:text-[#66b3b3]">
                            {{ $grade->grade ?? '-' }}
                        </p>
                    </div>

                    <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4 text-center">
                        <p class="text-sm text-purple-600 dark:text-purple-400 mb-1">Percentage</p>
                        <p class="text-3xl font-bold text-purple-700 dark:text-purple-300">
                            {{ number_format(($grade->marks_obtained / $grade->assessment->max_marks) * 100, 2) }}%
                        </p>
                    </div>
                </div>

                <!-- Remarks -->
                @if($grade->remarks)
                <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4 mb-6">
                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Remarks</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $grade->remarks }}</p>
                </div>
                @endif

                <!-- Grading Scale -->
                <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044] rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-[#8e7044] dark:text-[#c9a87e] mb-3">Grading Scale</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="text-center">
                            <div class="text-lg font-bold text-[#3b9b9b] dark:text-[#66b3b3]">A+</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">90-100%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-[#3b9b9b] dark:text-[#66b3b3]">A</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">80-89%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-[#be9a6c] dark:text-[#be9a6c]">B+</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">70-79%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-[#be9a6c] dark:text-[#be9a6c]">B</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">60-69%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-yellow-600 dark:text-yellow-400">C+</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">50-59%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-yellow-600 dark:text-yellow-400">C</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">40-49%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-orange-600 dark:text-orange-400">D</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">30-39%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-red-600 dark:text-red-400">F</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">0-29%</div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('students.show', $grade->student) }}" 
                       class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        View Student Profile
                    </a>
                    <a href="{{ route('assessments.show', $grade->assessment) }}" 
                       class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        View Assessment
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
