@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Reports</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Generate and view various school reports</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Attendance Report - Hide from Bursar -->
        @unless(auth()->user()->hasRole('Bursar'))
        <a href="{{ route('reports.attendance') }}" 
           class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow p-6 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-[#e8dcc8] dark:bg-[#7a5f3a]/30 rounded-lg">
                    <span class="material-symbols-outlined text-3xl text-[#be9a6c] dark:text-[#be9a6c]">fact_check</span>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2 group-hover:text-[#be9a6c] dark:group-hover:text-[#be9a6c]">
                Attendance Report
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                View attendance records, statistics, and trends
            </p>
        </a>
        @endunless

        <!-- Academic Report - Hide from Bursar -->
        @unless(auth()->user()->hasRole('Bursar'))
        <a href="{{ route('reports.academic') }}" 
           class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow p-6 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-[#cce9e9] dark:bg-[#1f5555]/30 rounded-lg">
                    <span class="material-symbols-outlined text-3xl text-[#3b9b9b] dark:text-[#66b3b3]">grade</span>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2 group-hover:text-[#3b9b9b] dark:group-hover:text-green-400">
                Academic Report
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                View grades, performance, and top performers
            </p>
        </a>
        @endunless

        <!-- Financial Report - Always visible -->
        <a href="{{ route('reports.financial') }}" 
           class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow p-6 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-[#cce9e9] dark:bg-[#1f5555]/30 rounded-lg">
                    <span class="material-symbols-outlined text-3xl text-[#3b9b9b] dark:text-[#66b3b3]">payments</span>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2 group-hover:text-[#3b9b9b] dark:group-hover:text-[#66b3b3]">
                Financial Report
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                View fee collections, payments, and defaulters
            </p>
        </a>

        <!-- Student Report - Hide from Bursar -->
        @unless(auth()->user()->hasRole('Bursar'))
        <a href="{{ route('reports.students') }}" 
           class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow p-6 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-orange-100 dark:bg-orange-900/30 rounded-lg">
                    <span class="material-symbols-outlined text-3xl text-orange-600 dark:text-orange-400">group</span>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2 group-hover:text-orange-600 dark:group-hover:text-orange-400">
                Student Report
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                View student enrollment and demographics
            </p>
        </a>
        @endunless
    </div>
</div>
@endsection
