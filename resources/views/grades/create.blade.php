@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Add Grades</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Record grades for students</p>
        </div>
        <a href="{{ route('grades.index') }}" 
           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back
        </a>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <ul class="list-disc list-inside text-red-700 dark:text-red-300">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Step 1: Select Assessment -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Step 1: Select Assessment</h3>
        <form method="GET" action="{{ route('grades.create') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Class -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Class *</label>
                <select name="class_id" 
                        id="class_id"
                        required
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Stream -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Stream</label>
                <select name="section_id" 
                        id="section_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Streams</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" 
                                data-class-id="{{ $section->class_id }}"
                                {{ request('section_id') == $section->id ? 'selected' : '' }}>
                            {{ $section->section_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Subject -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject *</label>
                <select name="subject_id" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->subject_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Assessment -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Assessment *</label>
                <select name="assessment_id" 
                        id="assessment_id"
                        required
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">{{ $assessments->count() > 0 ? 'Select Assessment' : 'No assessments available' }}</option>
                    @foreach($assessments as $assessment)
                        <option value="{{ $assessment->id }}" 
                                data-class-id="{{ $assessment->class_id }}"
                                data-subject-id="{{ $assessment->subject_id }}"
                                {{ request('assessment_id') == $assessment->id ? 'selected' : '' }}>
                            {{ $assessment->assessment_type }} - {{ $assessment->subject->subject_name ?? 'N/A' }} ({{ $assessment->max_marks }} marks) - {{ $assessment->date->format('M d, Y') }}
                        </option>
                    @endforeach
                </select>
                @if($assessments->count() == 0)
                <p class="text-xs text-red-600 dark:text-red-400 mt-1">
                    No assessments found. Please create an assessment first for the selected class and subject.
                </p>
                @endif
            </div>

            <!-- Load Button -->
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">search</span>
                    Load Students
                </button>
            </div>
        </form>
    </div>

    @if($students && $assessment)
    <!-- Step 2: Enter Grades -->
    <form action="{{ route('grades.store') }}" method="POST">
        @csrf
        <input type="hidden" name="assessment_id" value="{{ $assessment->id }}">

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <div class="p-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100">
                    Step 2: Enter Grades - {{ $assessment->subject->subject_name }} ({{ $assessment->assessment_type }})
                </h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    Maximum Marks: {{ $assessment->max_marks }} | Date: {{ $assessment->date->format('M d, Y') }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Admission No.</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Marks Obtained</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Grade</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($students as $index => $student)
                        @php
                            $existingGrade = $existingGrades->get($student->id);
                        @endphp
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center">
                                        <span class="text-[#be9a6c] dark:text-[#c9a87e] text-xs font-semibold">
                                            {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $student->first_name }} {{ $student->last_name }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                {{ $student->admission_number }}
                            </td>
                            <td class="px-4 py-3">
                                <input type="hidden" name="grades[{{ $index }}][student_id]" value="{{ $student->id }}">
                                <input type="number" 
                                       name="grades[{{ $index }}][marks_obtained]" 
                                       value="{{ $existingGrade ? $existingGrade->marks_obtained : '' }}"
                                       min="0" 
                                       max="{{ $assessment->max_marks }}"
                                       step="0.01"
                                       placeholder="0"
                                       class="w-24 mx-auto block px-3 py-2 text-center border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100"
                                       onchange="calculateGrade(this, {{ $assessment->max_marks }}, {{ $index }})">
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" 
                                       name="grades[{{ $index }}][grade]" 
                                       id="grade_{{ $index }}"
                                       value="{{ $existingGrade ? $existingGrade->grade : '' }}"
                                       placeholder="Auto"
                                       readonly
                                       class="w-16 mx-auto block px-3 py-2 text-center border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 bg-gray-50">
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" 
                                       name="grades[{{ $index }}][remarks]" 
                                       value="{{ $existingGrade ? $existingGrade->remarks : '' }}"
                                       placeholder="Optional remarks"
                                       class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Submit Button -->
            <div class="p-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        <strong>Grading Scale:</strong> 
                        A+ (90-100) | A (80-89) | B+ (70-79) | B (60-69) | C+ (50-59) | C (40-49) | D (30-39) | F (0-29)
                    </div>
                    <button type="submit" 
                            class="px-6 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">save</span>
                        Save Grades
                    </button>
                </div>
            </div>
        </div>
    </form>
    @endif
</div>

@push('scripts')
<script>
    // Filter Streams by class
    document.getElementById('class_id')?.addEventListener('change', function() {
        const classId = this.value;
        const sectionSelect = document.getElementById('section_id');
        const Streams = sectionSelect.querySelectorAll('option');
        
        sectionSelect.value = '';
        
        Streams.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block';
            } else if (!classId) {
                option.style.display = 'block';
            } else if (option.dataset.classId == classId) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
        
        // Also filter assessments by class
        filterAssessments();
    });

    // Filter assessments by class and subject
    function filterAssessments() {
        const classId = document.getElementById('class_id')?.value;
        const subjectId = document.querySelector('select[name="subject_id"]')?.value;
        const assessmentSelect = document.getElementById('assessment_id');
        const assessments = assessmentSelect?.querySelectorAll('option');
        
        if (!assessmentSelect) return;
        
        assessmentSelect.value = '';
        
        assessments.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block';
            } else {
                const matchClass = !classId || option.dataset.classId == classId;
                const matchSubject = !subjectId || option.dataset.subjectId == subjectId;
                
                if (matchClass && matchSubject) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            }
        });
    }

    // Filter assessments when subject changes
    document.querySelector('select[name="subject_id"]')?.addEventListener('change', filterAssessments);

    // Trigger on page load
    if (document.getElementById('class_id')?.value) {
        document.getElementById('class_id').dispatchEvent(new Event('change'));
    }

    // Calculate grade based on marks
    function calculateGrade(input, maxMarks, index) {
        const marks = parseFloat(input.value) || 0;
        const percentage = (marks / maxMarks) * 100;
        const gradeInput = document.getElementById('grade_' + index);
        
        let grade = '';
        if (percentage >= 90) grade = 'A+';
        else if (percentage >= 80) grade = 'A';
        else if (percentage >= 70) grade = 'B+';
        else if (percentage >= 60) grade = 'B';
        else if (percentage >= 50) grade = 'C+';
        else if (percentage >= 40) grade = 'C';
        else if (percentage >= 30) grade = 'D';
        else grade = 'F';
        
        gradeInput.value = grade;
    }
</script>
@endpush
@endsection
