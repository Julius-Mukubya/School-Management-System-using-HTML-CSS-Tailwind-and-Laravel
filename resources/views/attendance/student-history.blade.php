@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                Attendance History: {{ $student->first_name }} {{ $student->last_name }}
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $student->admission_number }}</p>
        </div>
        <a href="{{ route('students.show', $student) }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg">
            Back to Student
        </a>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Days</p>
            <h3 class="text-2xl font-bold">{{ $stats['total_days'] }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Present</p>
            <h3 class="text-2xl font-bold text-[#3b9b9b]">{{ $stats['present'] }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Absent</p>
            <h3 class="text-2xl font-bold text-red-600">{{ $stats['absent'] }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Attendance Rate</p>
            <h3 class="text-2xl font-bold text-[#be9a6c]">{{ $stats['percentage'] }}%</h3>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-left">Remarks</th>
                    <th class="px-4 py-3 text-left">Marked By</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($attendance as $record)
                <tr>
                    <td class="px-4 py-3">{{ $record->date->format('M d, Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($record->status == 'present')
                            <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565]">Present</span>
                        @elseif($record->status == 'absent')
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Absent</span>
                        @elseif($record->status == 'late')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Late</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044]">Excused</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $record->remarks ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $record->markedBy->username ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">
            {{ $attendance->links() }}
        </div>
    </div>
</div>
@endsection