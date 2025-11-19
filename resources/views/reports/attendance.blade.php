@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('reports.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Reports
        </a>
        <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Attendance Report</h1><a href="{{ route('reports.attendance.export-csv', request()->query()) }}" class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2"><span class="material-symbols-outlined text-sm">download</span>Export CSV</a></div>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View and analyze attendance records</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Present</p>
                    <p class="text-3xl font-bold text-[#3b9b9b] dark:text-[#66b3b3]">{{ $totalPresent }}</p>
                </div>
                <span class="material-symbols-outlined text-4xl text-[#3b9b9b] dark:text-[#66b3b3]">check_circle</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Absent</p>
                    <p class="text-3xl font-bold text-red-600 dark:text-red-400">{{ $totalAbsent }}</p>
                </div>
                <span class="material-symbols-outlined text-4xl text-red-600 dark:text-red-400">cancel</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Late</p>
                    <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ $totalLate }}</p>
                </div>
                <span class="material-symbols-outlined text-4xl text-yellow-600 dark:text-yellow-400">schedule</span>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('reports.attendance') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Class</label>
                <select name="class_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" 
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" 
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg">
                    Generate Report
                </button>
            </div>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Class</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($attendances as $attendance)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->student->first_name }} {{ $attendance->student->last_name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->class->class_name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($attendance->status === 'present')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">Present</span>
                            @elseif($attendance->status === 'absent')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">Absent</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">Late</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            No attendance records found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $attendances->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
