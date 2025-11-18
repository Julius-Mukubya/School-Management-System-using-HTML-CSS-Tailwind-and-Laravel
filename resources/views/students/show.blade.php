@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                {{ $student->first_name }} {{ $student->last_name }}
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                Admission No: {{ $student->admission_number }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('students.index') }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back
            </a>
            @can('students.edit')
            <a href="{{ route('students.edit', $student) }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit
            </a>
            @endcan
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Student Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex flex-col items-center">
                    <div class="w-24 h-24 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center mb-4">
                        <span class="text-4xl text-[#be9a6c] dark:text-[#c9a87e] font-bold">
                            {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $student->admission_number }}
                    </p>
                    <div class="mt-3">
                        @if($student->status == 'active')
                            <span class="px-3 py-1 text-sm rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                Active
                            </span>
                        @else
                            <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                {{ ucfirst($student->status) }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Personal Information</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Date of Birth</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->date_of_birth->format('M d, Y') }}
                            ({{ $student->date_of_birth->age }} years)
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Gender</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ ucfirst($student->gender) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Parent/Guardian Contact</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->parent_contact }}
                        </p>
                    </div>
                    @if($student->address)
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Address</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->address }}
                        </p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Enrollment Date</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->enrollment_date->format('M d, Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Academic Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Academic Information</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Class</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->class->class_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Stream</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->section->section_name ?? 'N/A' }}
                        </p>
                    </div>
                    @if($student->section && $student->section->room_number)
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Room Number</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                            {{ $student->section->room_number }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Statistics & Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Attendance Rate</p>
                    <h3 class="text-2xl font-bold text-[#3b9b9b] mt-1">
                        {{ $stats['attendance_percentage'] }}%
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        {{ $stats['present_days'] }}/{{ $stats['total_attendance'] }} days
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Fees</p>
                    <h3 class="text-2xl font-bold text-[#be9a6c] mt-1">
                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['total_fees']) }}
                    </h3>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pending Fees</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-1">
                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['pending_fees']) }}
                    </h3>
                </div>
            </div>

            <!-- Tabs -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex -mb-px">
                        <button onclick="showTab('attendance')" 
                                class="tab-button px-6 py-3 border-b-2 font-medium text-sm active"
                                data-tab="attendance">
                            Attendance
                        </button>
                        <button onclick="showTab('grades')" 
                                class="tab-button px-6 py-3 border-b-2 font-medium text-sm"
                                data-tab="grades">
                            Grades
                        </button>
                        <button onclick="showTab('fees')" 
                                class="tab-button px-6 py-3 border-b-2 font-medium text-sm"
                                data-tab="fees">
                            Fees
                        </button>
                        <button onclick="showTab('parents')" 
                                class="tab-button px-6 py-3 border-b-2 font-medium text-sm"
                                data-tab="parents">
                            Parents
                        </button>
                    </nav>
                </div>

                <!-- Attendance Tab -->
                <div id="attendance-tab" class="tab-content p-6">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Recent Attendance</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Date</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($student->attendance as $attendance)
                                <tr>
                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                                        {{ $attendance->date->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-2">
                                        @if($attendance->status == 'present')
                                            <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                                Present
                                            </span>
                                        @elseif($attendance->status == 'absent')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                Absent
                                            </span>
                                        @elseif($attendance->status == 'late')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                Late
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]">
                                                {{ ucfirst($attendance->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-gray-600 dark:text-gray-400">
                                        {{ $attendance->remarks ?? '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                        No attendance records found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Grades Tab -->
                <div id="grades-tab" class="tab-content p-6 hidden">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Academic Performance</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Subject</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Assessment</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Marks</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Grade</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($student->grades as $grade)
                                <tr>
                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                                        {{ $grade->assessment->subject->subject_name ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-2 text-gray-600 dark:text-gray-400">
                                        {{ $grade->assessment->assessment_type ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                                        {{ $grade->marks_obtained }}/{{ $grade->assessment->max_marks }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]">
                                            {{ $grade->grade ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                        No grades recorded yet
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Fees Tab -->
                <div id="fees-tab" class="tab-content p-6 hidden">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Fee Records</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Fee Type</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Amount</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Paid</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Balance</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($student->fees as $fee)
                                <tr>
                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                                        {{ $fee->feeStructure->fee_type ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->amount) }}
                                    </td>
                                    <td class="px-4 py-2 text-[#3b9b9b]">
                                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->amount_paid) }}
                                    </td>
                                    <td class="px-4 py-2 text-red-600">
                                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->balance) }}
                                    </td>
                                    <td class="px-4 py-2">
                                        @if($fee->status == 'paid')
                                            <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                                Paid
                                            </span>
                                        @elseif($fee->status == 'partial')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                Partial
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                {{ ucfirst($fee->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                        No fee records found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Parents Tab -->
                <div id="parents-tab" class="tab-content p-6 hidden">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Parent/Guardian Information</h4>
                    <div class="space-y-4">
                        @forelse($student->parents as $parent)
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h5 class="font-medium text-gray-800 dark:text-gray-100">
                                        {{ $parent->first_name }} {{ $parent->last_name }}
                                    </h5>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ ucfirst($parent->relationship) }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Phone</p>
                                    <p class="text-sm text-gray-800 dark:text-gray-100">{{ $parent->phone }}</p>
                                </div>
                                @if($parent->email)
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Email</p>
                                    <p class="text-sm text-gray-800 dark:text-gray-100">{{ $parent->email }}</p>
                                </div>
                                @endif
                                @if($parent->address)
                                <div class="md:col-span-2">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Address</p>
                                    <p class="text-sm text-gray-800 dark:text-gray-100">{{ $parent->address }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            No parent/guardian information added yet
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.add('hidden');
        });
        
        // Remove active class from all buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active', 'border-[#be9a6c]', 'text-[#be9a6c]');
            btn.classList.add('border-transparent', 'text-gray-500');
        });
        
        // Show selected tab
        document.getElementById(tabName + '-tab').classList.remove('hidden');
        
        // Add active class to clicked button
        const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
        activeBtn.classList.add('active', 'border-[#be9a6c]', 'text-[#be9a6c]');
        activeBtn.classList.remove('border-transparent', 'text-gray-500');
    }

    // Set initial active state
    document.querySelector('.tab-button.active').classList.add('border-[#be9a6c]', 'text-[#be9a6c]');
</script>
@endpush
@endsection