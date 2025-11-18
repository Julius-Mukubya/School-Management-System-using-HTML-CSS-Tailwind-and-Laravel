@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $assessment->assessment_name ?? $assessment->assessment_type }}</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $assessment->assessment_type }} - Assessment Details</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('assessments.index') }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back
            </a>
            <a href="{{ route('assessments.edit', $assessment) }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Assessment Info -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Assessment Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Class</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $assessment->class->class_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Subject</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $assessment->subject->subject_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Term</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $assessment->term->term_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Maximum Marks</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $assessment->max_marks }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Date</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $assessment->date->format('M d, Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mt-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Statistics</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Grades</p>
                        <p class="text-2xl font-bold text-[#be9a6c]">{{ $assessment->grades->count() }}</p>
                    </div>
                    @if($assessment->grades->count() > 0)
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Average Score</p>
                        <p class="text-2xl font-bold text-[#3b9b9b]">
                            {{ number_format($assessment->grades->avg('marks_obtained'), 2) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Highest Score</p>
                        <p class="text-2xl font-bold text-purple-600">
                            {{ $assessment->grades->max('marks_obtained') }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Grades List -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100">Student Grades</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Marks</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Grade</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($assessment->grades as $index => $grade)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $grade->student->first_name }} {{ $grade->student->last_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $grade->student->admission_number }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-center text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $grade->marks_obtained }}/{{ $assessment->max_marks }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-3 py-1 text-sm rounded-full 
                                        @if($grade->grade == 'A' || $grade->grade == 'A+') bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                                        @elseif($grade->grade == 'B' || $grade->grade == 'B+') bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]
                                        @elseif($grade->grade == 'C' || $grade->grade == 'C+') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                        @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300
                                        @endif">
                                        {{ $grade->grade ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $grade->remarks ?? '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                    No grades recorded yet for this assessment
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
