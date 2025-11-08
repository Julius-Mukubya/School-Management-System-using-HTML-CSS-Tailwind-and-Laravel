@extends('layouts.app')

@section('content')
<!-- Content -->
<div class="flex-1 overflow-y-auto p-4 md:p-6 space-y-6">
    <!-- Welcome Message -->
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            Welcome back, {{ auth()->user()->username }}!
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $schoolName }} - 
            @if($currentAcademicYear && $currentTerm)
                {{ $currentAcademicYear->year_name }} ({{ $currentTerm->term_name }})
            @endif
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Students -->
        <div class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                    <h3 class="text-2xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                        {{ number_format($stats['total_students']) }}
                    </h3>
                </div>
                <span class="material-symbols-outlined text-4xl text-blue-500">group</span>
            </div>
        </div>

        <!-- Total Teachers -->
        <div class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Teachers</p>
                    <h3 class="text-2xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                        {{ number_format($stats['total_teachers']) }}
                    </h3>
                </div>
                <span class="material-symbols-outlined text-4xl text-green-500">co_present</span>
            </div>
        </div>

        <!-- Total Classes/Sections -->
        <div class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Sections</p>
                    <h3 class="text-2xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                        {{ number_format($stats['total_classes']) }}
                    </h3>
                </div>
                <span class="material-symbols-outlined text-4xl text-purple-500">school</span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Revenue</p>
                    <h3 class="text-2xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                        {{ $currency }} {{ $stats['total_revenue'] }}
                    </h3>
                </div>
                <span class="material-symbols-outlined text-4xl text-yellow-500">payments</span>
            </div>
        </div>
    </div>

    <!-- Role-Specific Widgets -->
    @if(auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'Principal']))
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                <p class="text-sm text-blue-600 dark:text-blue-400">Pending Payments</p>
                <h4 class="text-xl font-bold text-blue-700 dark:text-blue-300 mt-1">
                    {{ $userData['pending_payments'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                <p class="text-sm text-green-600 dark:text-green-400">Today's Attendance</p>
                <h4 class="text-xl font-bold text-green-700 dark:text-green-300 mt-1">
                    {{ $userData['today_attendance'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                <p class="text-sm text-red-600 dark:text-red-400">Low Attendance Alert</p>
                <h4 class="text-xl font-bold text-red-700 dark:text-red-300 mt-1">
                    {{ $userData['low_attendance_students'] ?? 0 }}
                </h4>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('Bursar'))
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                <p class="text-sm text-green-600 dark:text-green-400">Today's Collection</p>
                <h4 class="text-xl font-bold text-green-700 dark:text-green-300 mt-1">
                    {{ $currency }} {{ number_format($userData['today_payments'] ?? 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                <p class="text-sm text-blue-600 dark:text-blue-400">This Month</p>
                <h4 class="text-xl font-bold text-blue-700 dark:text-blue-300 mt-1">
                    {{ $currency }} {{ number_format($userData['this_month_payments'] ?? 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                <p class="text-sm text-red-600 dark:text-red-400">Pending Fees</p>
                <h4 class="text-xl font-bold text-red-700 dark:text-red-300 mt-1">
                    {{ $userData['pending_fees_count'] ?? 0 }}
                </h4>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('Student'))
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                <p class="text-sm text-blue-600 dark:text-blue-400">My Class</p>
                <h4 class="text-lg font-bold text-blue-700 dark:text-blue-300 mt-1">
                    {{ $userData['my_class']->class_name ?? 'N/A' }} - {{ $userData['my_section']->section_name ?? 'N/A' }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                <p class="text-sm text-yellow-600 dark:text-yellow-400">Pending Fees</p>
                <h4 class="text-xl font-bold text-yellow-700 dark:text-yellow-300 mt-1">
                    {{ $currency }} {{ number_format($userData['pending_fees'] ?? 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                <p class="text-sm text-green-600 dark:text-green-400">Attendance</p>
                <h4 class="text-xl font-bold text-green-700 dark:text-green-300 mt-1">
                    {{ $userData['attendance_percentage'] ?? 0 }}%
                </h4>
            </div>
        </div>
    @endif

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Student Enrollment Trend -->
        <div class="rounded-lg bg-white dark:bg-gray-800 p-4 shadow">
            <h4 class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-4">Student Enrollment Trend</h4>
            <canvas id="enrollmentChart" class="h-48"></canvas>
        </div>

        <!-- Fees Collection Overview -->
        <div class="rounded-lg bg-white dark:bg-gray-800 p-4 shadow">
            <h4 class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-4">
                Fees Collection Overview
                @if($feesCollection['collection_percentage'] > 0)
                    <span class="text-xs text-green-600 dark:text-green-400 ml-2">
                        ({{ $feesCollection['collection_percentage'] }}% collected)
                    </span>
                @endif
            </h4>
            <canvas id="feesChart" class="h-48"></canvas>
        </div>
    </div>

    <!-- Announcements & Quick Links -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Recent Announcements -->
        <div class="rounded-lg bg-white dark:bg-gray-800 p-4 shadow space-y-3">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-medium text-gray-700 dark:text-gray-200">Recent Announcements</h4>
                <a href="#" class="text-xs text-blue-500 hover:text-blue-600">
                    View All
                </a>
            </div>

            @forelse($announcements as $announcement)
                <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <p class="font-medium text-gray-800 dark:text-gray-100">{{ $announcement->title }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">
                        {{ Str::limit($announcement->content, 80) }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ $announcement->date->format('M d, Y') }}
                    </p>
                </div>
            @empty
                <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-700 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">No announcements available</p>
                </div>
            @endforelse
        </div>

        <!-- Quick Links -->
        <div class="lg:col-span-2 rounded-lg bg-white dark:bg-gray-800 p-4 shadow">
            <h4 class="font-medium text-gray-700 dark:text-gray-200 mb-3">Quick Links</h4>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @can('students.view')
                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">group</span>
                    <p class="text-sm">Students</p>
                </a>
                @endcan

                @can('teachers.view')
                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">co_present</span>
                    <p class="text-sm">Teachers</p>
                </a>
                @endcan

                @can('fees.view')
                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">payments</span>
                    <p class="text-sm">Fees</p>
                </a>
                @endcan

                @can('library.view')
                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">menu_book</span>
                    <p class="text-sm">Library</p>
                </a>
                @endcan

                @can('attendance.view')
                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">fact_check</span>
                    <p class="text-sm">Attendance</p>
                </a>
                @endcan

                @can('reports.academic')
                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">bar_chart</span>
                    <p class="text-sm">Reports</p>
                </a>
                @endcan

                @can('settings.view')
                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">settings</span>
                    <p class="text-sm">Settings</p>
                </a>
                @endcan

                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">event</span>
                    <p class="text-sm">Events</p>
                </a>

                <a href="#"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-blue-800/20 transition">
                    <span class="material-symbols-outlined text-blue-500">schedule</span>
                    <p class="text-sm">Timetable</p>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Enrollment Trend Chart
    const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
    new Chart(enrollmentCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($enrollmentTrend['labels']) !!},
            datasets: [{
                label: 'Total Students',
                data: {!! json_encode($enrollmentTrend['data']) !!},
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Fees Collection Chart
    const feesCtx = document.getElementById('feesChart').getContext('2d');
    new Chart(feesCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($feesCollection['labels']) !!},
            datasets: [
                {
                    label: 'Collected',
                    data: {!! json_encode($feesCollection['collected']) !!},
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                },
                {
                    label: 'Pending',
                    data: {!! json_encode($feesCollection['pending']) !!},
                    backgroundColor: 'rgba(239, 68, 68, 0.7)',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '{{ $currency }} ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection