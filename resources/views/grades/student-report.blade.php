@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                Student Report Card
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                {{ $student->first_name }} {{ $student->last_name }} - {{ $student->admission_number }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('students.show', $student) }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to Student
            </a>
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">print</span>
                Print Report
            </button>
        </div>
    </div>

    <!-- Term Selector -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('grades.student-report', $student) }}" class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Select Term</label>
                <select name="term_id" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}" {{ $termId == $term->id ? 'selected' : '' }}>
                            {{ $term->term_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" 
                    class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">refresh</span>
                Load Report
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Student Info Card -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex flex-col items-center mb-4">
                    <div class="w-20 h-20 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center mb-3">
                        <span class="text-3xl text-[#be9a6c] dark:text-[#c9a87e] font-bold">
                            {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $student->admission_number }}
                    </p>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Class:</span>
                        <span class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->class->class_name ?? 'N/A' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Stream:</span>
                        <span class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->section->section_name ?? 'N/A' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Date of Birth:</span>
                        <span class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->date_of_birth->format('M d, Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Overall Performance -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mt-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Overall Performance</h3>
                <div class="space-y-4">
                    <div class="text-center p-4 bg-[#f5ede3] dark:bg-[#7a5f3a]/20 rounded-lg">
                        <p class="text-sm text-[#be9a6c] dark:text-[#be9a6c] mb-1">Total Marks</p>
                        <p class="text-2xl font-bold text-[#a68558] dark:text-[#c9a87e]">
                            {{ $obtainedMarks }}/{{ $totalMarks }}
                        </p>
                    </div>
                    <div class="text-center p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 rounded-lg">
                        <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3] mb-1">Percentage</p>
                        <p class="text-2xl font-bold text-[#2d7a7a] dark:text-[#66b3b3]">
                            {{ $percentage }}%
                        </p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                        <p class="text-sm text-purple-600 dark:text-purple-400 mb-1">Overall Grade</p>
                        <p class="text-2xl font-bold text-purple-700 dark:text-purple-300">
                            @if($percentage >= 90) A+
                            @elseif($percentage >= 80) A
                            @elseif($percentage >= 70) B+
                            @elseif($percentage >= 60) B
                            @elseif($percentage >= 50) C+
                            @elseif($percentage >= 40) C
                            @elseif($percentage >= 30) D
                            @else F
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grades Table -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="p-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100">Subject-wise Performance</h3>
                </div>

                @if($grades->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Subject</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Assessment</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Marks</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Percentage</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Grade</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($grades as $index => $grade)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $grade->assessment->subject->subject_name ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $grade->assessment->assessment_type }}
                                </td>
                                <td class="px-4 py-3 text-center text-sm text-gray-900 dark:text-gray-100">
                                    <span class="font-semibold">{{ $grade->marks_obtained }}</span>/{{ $grade->assessment->max_marks }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $subjectPercentage = ($grade->marks_obtained / $grade->assessment->max_marks) * 100;
                                    @endphp
                                    <span class="font-semibold 
                                        @if($subjectPercentage >= 75) text-[#3b9b9b]
                                        @elseif($subjectPercentage >= 50) text-[#be9a6c]
                                        @elseif($subjectPercentage >= 40) text-yellow-600
                                        @else text-red-600
                                        @endif">
                                        {{ number_format($subjectPercentage, 2) }}%
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-3 py-1 text-sm rounded-full 
                                        @if($grade->grade == 'A+' || $grade->grade == 'A') bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                                        @elseif($grade->grade == 'B+' || $grade->grade == 'B') bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]
                                        @elseif($grade->grade == 'C+' || $grade->grade == 'C') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                        @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300
                                        @endif">
                                        {{ $grade->grade ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $grade->remarks ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Performance Summary -->
                <div class="p-6 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-3">Performance Summary</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Total Subjects</p>
                            <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $grades->count() }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Average Score</p>
                            <p class="text-xl font-bold text-[#be9a6c]">{{ $percentage }}%</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Status</p>
                            <p class="text-xl font-bold 
                                @if($percentage >= 40) text-[#3b9b9b]
                                @else text-red-600
                                @endif">
                                @if($percentage >= 40) Pass @else Fail @endif
                            </p>
                        </div>
                    </div>
                </div>
                @else
                <div class="p-12 text-center">
                    <span class="material-symbols-outlined text-6xl text-gray-400 mb-4 block">grade</span>
                    <p class="text-gray-500 dark:text-gray-400 mb-2">No grades recorded</p>
                    <p class="text-sm text-gray-400 dark:text-gray-500">No grades found for the selected term</p>
                </div>
                @endif
            </div>

            <!-- Grading Scale -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mt-6">
                <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Grading Scale</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="text-center p-3 bg-[#e6f4f4] dark:bg-[#1f5555]/20 rounded-lg">
                        <div class="text-lg font-bold text-[#3b9b9b] dark:text-[#66b3b3]">A+</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">90-100%</div>
                    </div>
                    <div class="text-center p-3 bg-[#e6f4f4] dark:bg-[#1f5555]/20 rounded-lg">
                        <div class="text-lg font-bold text-[#3b9b9b] dark:text-[#66b3b3]">A</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">80-89%</div>
                    </div>
                    <div class="text-center p-3 bg-[#f5ede3] dark:bg-[#7a5f3a]/20 rounded-lg">
                        <div class="text-lg font-bold text-[#be9a6c] dark:text-[#be9a6c]">B+</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">70-79%</div>
                    </div>
                    <div class="text-center p-3 bg-[#f5ede3] dark:bg-[#7a5f3a]/20 rounded-lg">
                        <div class="text-lg font-bold text-[#be9a6c] dark:text-[#be9a6c]">B</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">60-69%</div>
                    </div>
                    <div class="text-center p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                        <div class="text-lg font-bold text-yellow-600 dark:text-yellow-400">C+</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">50-59%</div>
                    </div>
                    <div class="text-center p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                        <div class="text-lg font-bold text-yellow-600 dark:text-yellow-400">C</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">40-49%</div>
                    </div>
                    <div class="text-center p-3 bg-orange-50 dark:bg-orange-900/20 rounded-lg">
                        <div class="text-lg font-bold text-orange-600 dark:text-orange-400">D</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">30-39%</div>
                    </div>
                    <div class="text-center p-3 bg-red-50 dark:bg-red-900/20 rounded-lg">
                        <div class="text-lg font-bold text-red-600 dark:text-red-400">F</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">0-29%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
    }
}
</style>
@endsection
