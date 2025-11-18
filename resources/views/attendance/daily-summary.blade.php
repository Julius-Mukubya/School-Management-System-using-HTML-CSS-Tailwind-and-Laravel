@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Daily Attendance Summary</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Overview for {{ \Carbon\Carbon::parse($date)->format('l, F d, Y') }}</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('attendance.index') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">fact_check</span>
                Mark Attendance
            </a>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
        <form method="GET" class="flex flex-col sm:flex-row gap-2">
            <input type="date" 
                   name="date" 
                   value="{{ $date }}" 
                   max="{{ date('Y-m-d') }}"
                   class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            <button type="submit" 
                    class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-sm">refresh</span>
                Load Summary
            </button>
        </form>
    </div>

    <!-- Overall Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Students</p>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $overallStats['total_students'] }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Marked</p>
            <h3 class="text-2xl font-bold text-[#be9a6c]">{{ $overallStats['total_marked'] }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Present</p>
            <h3 class="text-2xl font-bold text-[#3b9b9b]">{{ $overallStats['total_present'] }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Absent</p>
            <h3 class="text-2xl font-bold text-red-600">{{ $overallStats['total_absent'] }}</h3>
        </div>
    </div>

    <!-- Class-wise Summary -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-4 bg-gray-50 dark:bg-gray-700 border-b">
            <h3 class="font-semibold">Class-wise Attendance</h3>
        </div>
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">Class</th>
                    <th class="px-4 py-3 text-center">Total</th>
                    <th class="px-4 py-3 text-center">Present</th>
                    <th class="px-4 py-3 text-center">Absent</th>
                    <th class="px-4 py-3 text-center">Late</th>
                    <th class="px-4 py-3 text-center">Excused</th>
                    <th class="px-4 py-3 text-center">Percentage</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($summary as $row)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $row->class_name }}</td>
                    <td class="px-4 py-3 text-center">{{ $row->total }}</td>
                    <td class="px-4 py-3 text-center text-[#3b9b9b]">{{ $row->present }}</td>
                    <td class="px-4 py-3 text-center text-red-600">{{ $row->absent }}</td>
                    <td class="px-4 py-3 text-center text-yellow-600">{{ $row->late }}</td>
                    <td class="px-4 py-3 text-center text-[#be9a6c]">{{ $row->excused }}</td>
                    <td class="px-4 py-3 text-center font-semibold">
                        {{ $row->total > 0 ? round(($row->present / $row->total) * 100, 2) : 0 }}%
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection