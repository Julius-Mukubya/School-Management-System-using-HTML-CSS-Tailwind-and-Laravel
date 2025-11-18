@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Mark Attendance</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Record daily student attendance - {{ \Carbon\Carbon::parse($selectedDate)->format('l, F d, Y') }}</p>
        </div>
        <div class="mt-4 md:mt-0 flex flex-wrap gap-2">
            <a href="{{ route('attendance.reports') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2 transition">
                <span class="material-symbols-outlined text-sm">bar_chart</span>
                Reports
            </a>
            <a href="{{ route('attendance.daily-summary') }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2 transition">
                <span class="material-symbols-outlined text-sm">summarize</span>
                Daily Summary
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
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

    <!-- Filter Stream -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('attendance.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date</label>
                <input type="date" 
                       name="date" 
                       value="{{ $selectedDate }}"
                       max="{{ date('Y-m-d') }}"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- Class -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Class</label>
                <select name="class_id" 
                        id="class_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Class</option>
                    <option value="all" {{ $selectedClass == 'all' ? 'selected' : '' }}>All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>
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
                    <option value="">Select Stream</option>
                    <option value="all" {{ $selectedSection == 'all' ? 'selected' : '' }}>All Streams</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" 
                                data-class-id="{{ $section->class_id }}"
                                {{ $selectedSection == $section->id ? 'selected' : '' }}>
                            {{ $section->section_name }}
                        </option>
                    @endforeach
                </select>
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

    @if($students)
    <!-- Quick Actions -->
    <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044] rounded-lg p-4 mb-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-[#a68558] dark:text-[#c9a87e]">
                <strong>{{ $students->count() }}</strong> students loaded. Quick actions:
            </p>
            <div class="flex gap-2">
                <button onclick="markAllAs('present')" 
                        class="px-3 py-1 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded text-sm">
                    Mark All Present
                </button>
                <button onclick="markAllAs('absent')" 
                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm">
                    Mark All Absent
                </button>
            </div>
        </div>
    </div>

    <!-- Attendance Form -->
    <form action="{{ route('attendance.store') }}" method="POST">
        @csrf
        <input type="hidden" name="date" value="{{ $selectedDate }}">
        <input type="hidden" name="class_id" value="{{ $selectedClass }}">
        <input type="hidden" name="section_id" value="{{ $selectedSection }}">

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Admission No.</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Class/Stream</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($students as $index => $student)
                        @php
                            $existingRecord = $attendanceRecords->get($student->id);
                            $currentStatus = $existingRecord ? $existingRecord->status : 'present';
                            $currentRemarks = $existingRecord ? $existingRecord->remarks : '';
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
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                {{ $student->class->class_name ?? 'N/A' }} - {{ $student->section->section_name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <input type="hidden" name="attendance[{{ $index }}][student_id]" value="{{ $student->id }}">
                                <div class="flex justify-center gap-2">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="radio" 
                                               name="attendance[{{ $index }}][status]" 
                                               value="present"
                                               {{ $currentStatus == 'present' ? 'checked' : '' }}
                                               class="w-4 h-4 text-[#3b9b9b]">
                                        <span class="ml-1 text-sm text-[#3b9b9b]">P</span>
                                    </label>
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="radio" 
                                               name="attendance[{{ $index }}][status]" 
                                               value="absent"
                                               {{ $currentStatus == 'absent' ? 'checked' : '' }}
                                               class="w-4 h-4 text-red-600">
                                        <span class="ml-1 text-sm text-red-600">A</span>
                                    </label>
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="radio" 
                                               name="attendance[{{ $index }}][status]" 
                                               value="late"
                                               {{ $currentStatus == 'late' ? 'checked' : '' }}
                                               class="w-4 h-4 text-yellow-600">
                                        <span class="ml-1 text-sm text-yellow-600">L</span>
                                    </label>
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="radio" 
                                               name="attendance[{{ $index }}][status]" 
                                               value="excused"
                                               {{ $currentStatus == 'excused' ? 'checked' : '' }}
                                               class="w-4 h-4 text-[#be9a6c]">
                                        <span class="ml-1 text-sm text-[#be9a6c]">E</span>
                                    </label>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" 
                                       name="attendance[{{ $index }}][remarks]" 
                                       value="{{ $currentRemarks }}"
                                       placeholder="Optional remarks"
                                       class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded dark:bg-gray-700 dark:text-gray-100">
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
                        <strong>Legend:</strong> 
                        <span class="text-[#3b9b9b]">P = Present</span> | 
                        <span class="text-red-600">A = Absent</span> | 
                        <span class="text-yellow-600">L = Late</span> | 
                        <span class="text-[#be9a6c]">E = Excused</span>
                    </div>
                    <button type="submit" 
                            class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">save</span>
                        Save Attendance
                    </button>
                </div>
            </div>
        </div>
    </form>
    @else
    <!-- No Students Loaded -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
        <span class="material-symbols-outlined text-6xl text-gray-400 mb-4">group</span>
        <p class="text-gray-500 dark:text-gray-400 mb-2">No students loaded</p>
        <p class="text-sm text-gray-400 dark:text-gray-500">Please select a date, class, and Stream to mark attendance</p>
    </div>
    @endif
</div>

@push('scripts')
<script>
    // Filter Streams by class
    document.getElementById('class_id')?.addEventListener('change', function() {
        const classId = this.value;
        const sectionSelect = document.getElementById('section_id');
        const Streams = sectionSelect.querySelectorAll('option');
        
        // If "All Classes" is selected, show "All Streams" and hide individual Streams
        if (classId === 'all') {
            sectionSelect.value = 'all';
            Streams.forEach(option => {
                if (option.value === '' || option.value === 'all') {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
            // Lock Stream to "All Streams"
            sectionSelect.disabled = true;
        } else {
            sectionSelect.disabled = false;
            sectionSelect.value = '';
            
            Streams.forEach(option => {
                if (option.value === '' || option.value === 'all') {
                    option.style.display = 'block';
                } else if (!classId) {
                    option.style.display = 'block';
                } else if (option.dataset.classId == classId) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
        }
    });

    // Trigger on page load
    if (document.getElementById('class_id')?.value) {
        document.getElementById('class_id').dispatchEvent(new Event('change'));
    }

    // Quick mark all function
    function markAllAs(status) {
        const radios = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
        radios.forEach(radio => {
            radio.checked = true;
        });
    }
</script>
@endpush
@endsection