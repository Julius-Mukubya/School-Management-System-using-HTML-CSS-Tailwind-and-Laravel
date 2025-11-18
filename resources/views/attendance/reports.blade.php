@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Attendance Reports</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View attendance statistics and records</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            @if($reportData)
            <a href="{{ route('attendance.export', request()->query()) }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span>
                Export CSV
            </a>
            @endif
            <a href="{{ route('attendance.index') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">fact_check</span>
                Mark Attendance
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('attendance.reports') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Start Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Start Date</label>
                <input type="date" 
                       name="start_date" 
                       value="{{ $startDate }}"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- End Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">End Date</label>
                <input type="date" 
                       name="end_date" 
                       value="{{ $endDate }}"
                       max="{{ date('Y-m-d') }}"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- Class -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Class</label>
                <select name="class_id" 
                        id="report_class_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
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
                                {{ $sectionId == $section->id ? 'selected' : '' }}>
                            {{ $section->section_name }}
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
    <!-- Report Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">
                Attendance Report: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Admission No.</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Days</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Present</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Absent</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Late</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Excused</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Percentage</th>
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
                            {{ $data['total_days'] }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                {{ $data['present'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                {{ $data['absent'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                {{ $data['late'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]">
                                {{ $data['excused'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($data['percentage'] >= 75)
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3] font-semibold">
                                    {{ $data['percentage'] }}%
                                </span>
                            @elseif($data['percentage'] >= 50)
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 font-semibold">
                                    {{ $data['percentage'] }}%
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 font-semibold">
                                    {{ $data['percentage'] }}%
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('attendance.student-history', $data['student']) }}" 
                               class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" 
                               title="View History">
                                <span class="material-symbols-outlined text-sm">history</span>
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
        <p class="text-sm text-gray-400 dark:text-gray-500">Please select date range, class, and Stream to generate attendance report</p>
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