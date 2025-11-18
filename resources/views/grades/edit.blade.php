@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit Grade</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update student grade information</p>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Student Info Card -->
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

            <!-- Assessment Info Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mt-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Assessment Details</h3>
                <div class="space-y-2 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Subject:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->subject->subject_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Assessment Type:</span>
                        <p class="font-medium text-gray-800 dark:text-gray-100">
                            {{ $grade->assessment->assessment_type ?? 'N/A' }}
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

        <!-- Edit Form -->
        <div class="lg:col-span-2">
            <form action="{{ route('grades.update', $grade) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-6">Grade Information</h3>

                    <div class="space-y-6">
                        <!-- Marks Obtained -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Marks Obtained *
                            </label>
                            <input type="number" 
                                   name="marks_obtained" 
                                   id="marks_obtained"
                                   value="{{ old('marks_obtained', $grade->marks_obtained) }}"
                                   min="0" 
                                   max="{{ $grade->assessment->max_marks }}"
                                   step="0.01"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]"
                                   onchange="calculateGrade()">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Maximum marks: {{ $grade->assessment->max_marks }}
                            </p>
                        </div>

                        <!-- Grade -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Grade
                            </label>
                            <input type="text" 
                                   name="grade" 
                                   id="grade"
                                   value="{{ old('grade', $grade->grade) }}"
                                   readonly
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 bg-gray-50">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Grade is automatically calculated based on marks
                            </p>
                        </div>

                        <!-- Percentage Display -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Percentage
                            </label>
                            <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg">
                                <span id="percentage" class="text-lg font-semibold text-[#be9a6c] dark:text-[#be9a6c]">
                                    {{ number_format(($grade->marks_obtained / $grade->assessment->max_marks) * 100, 2) }}%
                                </span>
                            </div>
                        </div>

                        <!-- Remarks -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Remarks
                            </label>
                            <textarea name="remarks" 
                                      rows="3"
                                      placeholder="Optional remarks about the student's performance"
                                      class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:ring-2 focus:ring-[#be9a6c]">{{ old('remarks', $grade->remarks) }}</textarea>
                        </div>

                        <!-- Grading Scale Info -->
                        <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044] rounded-lg p-4">
                            <h4 class="text-sm font-semibold text-[#8e7044] dark:text-[#c9a87e] mb-2">Grading Scale</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs text-[#a68558] dark:text-[#be9a6c]">
                                <div>A+ : 90-100%</div>
                                <div>A : 80-89%</div>
                                <div>B+ : 70-79%</div>
                                <div>B : 60-69%</div>
                                <div>C+ : 50-59%</div>
                                <div>C : 40-49%</div>
                                <div>D : 30-39%</div>
                                <div>F : 0-29%</div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="{{ route('grades.index') }}" 
                               class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">save</span>
                                Update Grade
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const maxMarks = {{ $grade->assessment->max_marks }};

    function calculateGrade() {
        const marksInput = document.getElementById('marks_obtained');
        const gradeInput = document.getElementById('grade');
        const percentageSpan = document.getElementById('percentage');
        
        const marks = parseFloat(marksInput.value) || 0;
        const percentage = (marks / maxMarks) * 100;
        
        // Update percentage display
        percentageSpan.textContent = percentage.toFixed(2) + '%';
        
        // Calculate grade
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

    // Initialize on page load
    calculateGrade();
</script>
@endpush
@endsection
