@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Grade Reports</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View academic performance reports</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            {{-- @if($reportData)
            <a href="{{ route('grades.export', request()->query()) }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span>
                Export CSV
            </a>
            @endif --}}
            <a href="{{ route('grades.index') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">grade</span>
                Manage Grades
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('grades.reports') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Class -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Class</label>
                <select name="class_id" 
                        id="report_class_id"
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
                        id="report_section_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Stream</option>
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
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject</label>
                <select name="subject_id" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->subject_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Term -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Term</label>
                <select name="term_id" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Terms</option>
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                            {{ $term->term_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Generate Button -->
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">bar_chart</span>
                    Generate Report
                </button>
            </div>
        </form>
    </div>

    @if($reportData)
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $stats['total_students'] }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Average Score</p>
            <h3 class="text-2xl font-bold text-[#be9a6c]">{{ number_format($stats['average_score'], 2) }}%</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Pass Rate</p>
            <h3 class="text-2xl font-bold text-[#3b9b9b]">{{ number_format($stats['pass_rate'], 2) }}%</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Fail Rate</p>
            <h3 class="text-2xl font-bold text-red-600">{{ number_format($stats['fail_rate'], 2) }}%</h3>
        </div>
    </div>

    <!-- Grade Distribution Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Grade Distribution</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
            @foreach($stats['grade_distribution'] as $grade => $count)
            <div class="text-center">
                <div class="text-3xl font-bold 
                    @if($grade == 'A+' || $grade == 'A') text-[#3b9b9b]
                    @elseif($grade == 'B+' || $grade == 'B') text-[#be9a6c]
                    @elseif($grade == 'C+' || $grade == 'C') text-yellow-600
                    @else text-red-600
                    @endif">
                    {{ $count }}
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400">Grade {{ $grade }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Report Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">Student Performance Report</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Admission No.</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Assessments</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Average Score</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Average Grade</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Performance</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($reportData as $index => $data)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center">
                                    <span class="text-[#be9a6c] dark:text-[#c9a87e] text-xs font-semibold">
                                        {{ substr($data['student']->first_name, 0, 1) }}{{ substr($data['student']->last_name, 0, 1) }}
                                    </span>
                                </div>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $data['student']->first_name }} {{ $data['student']->last_name }}
                                </p>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $data['student']->admission_number }}
                        </td>
                        <td class="px-4 py-3 text-center text-sm text-gray-900 dark:text-gray-100">
                            {{ $data['total_assessments'] }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="font-semibold 
                                @if($data['average_percentage'] >= 75) text-[#3b9b9b]
                                @elseif($data['average_percentage'] >= 50) text-[#be9a6c]
                                @elseif($data['average_percentage'] >= 40) text-yellow-600
                                @else text-red-600
                                @endif">
                                {{ number_format($data['average_percentage'], 2) }}%
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-3 py-1 text-sm rounded-full 
                                @if($data['average_grade'] == 'A+' || $data['average_grade'] == 'A') bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                                @elseif($data['average_grade'] == 'B+' || $data['average_grade'] == 'B') bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]
                                @elseif($data['average_grade'] == 'C+' || $data['average_grade'] == 'C') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300
                                @endif">
                                {{ $data['average_grade'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($data['average_percentage'] >= 75)
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                    Excellent
                                </span>
                            @elseif($data['average_percentage'] >= 60)
                                <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]">
                                    Good
                                </span>
                            @elseif($data['average_percentage'] >= 40)
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                    Average
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                    Needs Improvement
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('students.show', $data['student']) }}" 
                               class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" 
                               title="View Details">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <!-- No Report Generated -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
        <span class="material-symbols-outlined text-6xl text-gray-400 mb-4">bar_chart</span>
        <p class="text-gray-500 dark:text-gray-400 mb-2">No report generated</p>
        <p class="text-sm text-gray-400 dark:text-gray-500">Please select filters and click "Generate Report" to view grade statistics</p>
    </div>
    @endif
</div>

@push('scripts')
<script>
    // Filter Streams by class
    document.getElementById('report_class_id')?.addEventListener('change', function() {
        const classId = this.value;
        const sectionSelect = document.getElementById('report_section_id');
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
    });

    // Trigger on page load
    if (document.getElementById('report_class_id')?.value) {
        document.getElementById('report_class_id').dispatchEvent(new Event('change'));
    }
</script>
@endpush
@endsection
