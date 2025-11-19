@extends('layouts.app')

@section('content')
<!-- Content -->
<div class="flex-1 overflow-y-auto p-4 md:p-6 space-y-6">
    <!-- Welcome Message -->
    <div class="mb-4">
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                Welcome back, {{ auth()->user()->username }}!
            </h2>
            @if(auth()->user()->roles->first())
                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                    @if(auth()->user()->hasRole('Super Admin')) bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                    @elseif(auth()->user()->hasRole('Admin')) bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#d4b894]
                    @elseif(auth()->user()->hasRole('Teacher')) bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]
                    @elseif(auth()->user()->hasRole('Student')) bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                    @elseif(auth()->user()->hasRole('Bursar')) bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300
                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                    @endif">
                    <span class="material-symbols-outlined text-xs align-middle">badge</span>
                    {{ auth()->user()->roles->first()->role_name }}
                </span>
            @endif
        </div>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
            {{ $schoolName }} - 
            @if($currentAcademicYear && $currentTerm)
                {{ $currentAcademicYear->year_name }} ({{ $currentTerm->term_name }})
            @endif
        </p>
    </div>

    <!-- Statistics Cards -->
    @if(auth()->user()->hasRole('Bursar'))
        <!-- Bursar gets 2-column layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-6 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                        <h3 class="text-3xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                            {{ number_format($stats['total_students']) }}
                        </h3>
                    </div>
                    <span class="material-symbols-outlined text-5xl text-[#be9a6c]">group</span>
                </div>
            </div>
            <div class="p-6 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Revenue</p>
                        <h3 class="text-3xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                            {{ $currency }} {{ $stats['total_revenue'] }}
                        </h3>
                    </div>
                    <span class="material-symbols-outlined text-5xl text-yellow-500">payments</span>
                </div>
            </div>
        </div>
    @else
        <!-- Other roles get 4-column layout -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Students - Show to Admin, Teacher -->
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Teacher']))
            <div class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                        <h3 class="text-2xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                            {{ number_format($stats['total_students']) }}
                        </h3>
                    </div>
                    <span class="material-symbols-outlined text-4xl text-[#be9a6c]">group</span>
                </div>
            </div>
            @endif

            <!-- Total Teachers - Show to Admin only -->
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
            <div class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Teachers</p>
                        <h3 class="text-2xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                            {{ number_format($stats['total_teachers']) }}
                        </h3>
                    </div>
                    <span class="material-symbols-outlined text-4xl text-[#3b9b9b]">co_present</span>
                </div>
            </div>
            @endif

            <!-- Total Classes/Sections - Show to Admin, Teacher -->
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Teacher']))
            <div class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Streams</p>
                        <h3 class="text-2xl font-semibold mt-2 text-gray-800 dark:text-gray-100">
                            {{ number_format($stats['total_classes']) }}
                        </h3>
                    </div>
                    <span class="material-symbols-outlined text-4xl text-[#3b9b9b]">school</span>
                </div>
            </div>
            @endif

            <!-- Total Revenue - Show to Admin only (not Bursar here) -->
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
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
            @endif
        </div>
    @endif

    <!-- Role-Specific Widgets -->
    @if(auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'Principal']))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">Pending Payments</p>
                <h4 class="text-xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    {{ $userData['pending_payments'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Today's Attendance</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    {{ $userData['today_attendance'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                <p class="text-sm text-red-600 dark:text-red-400">Low Attendance Alert</p>
                <h4 class="text-xl font-bold text-red-700 dark:text-red-300 mt-1">
                    {{ $userData['low_attendance_students'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Total Users</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    {{ $userData['total_users'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">Library Books</p>
                <h4 class="text-xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    {{ $userData['total_books'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-pink-50 dark:bg-pink-900/20 border border-pink-200 dark:border-pink-800">
                <p class="text-sm text-pink-600 dark:text-pink-400">Books Issued</p>
                <h4 class="text-xl font-bold text-pink-700 dark:text-pink-300 mt-1">
                    {{ $userData['books_issued'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800">
                <p class="text-sm text-orange-600 dark:text-orange-400">Pending Expenses</p>
                <h4 class="text-xl font-bold text-orange-700 dark:text-orange-300 mt-1">
                    {{ $userData['pending_expenses'] ?? 0 }}
                </h4>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('Bursar'))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-6 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Today's Collection</p>
                <h4 class="text-2xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    UGX {{ number_format($userData['today_payments'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-6 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">This Month Revenue</p>
                <h4 class="text-2xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    UGX {{ number_format($userData['this_month_payments'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-6 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                <p class="text-sm text-red-600 dark:text-red-400">Pending Fees</p>
                <h4 class="text-2xl font-bold text-red-700 dark:text-red-300 mt-1">
                    {{ $userData['pending_fees_count'] ?? 0 }} Students
                </h4>
            </div>
            <div class="p-6 rounded-lg bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800">
                <p class="text-sm text-orange-600 dark:text-orange-400">This Month Expenses</p>
                <h4 class="text-2xl font-bold text-orange-700 dark:text-orange-300 mt-1">
                    UGX {{ number_format($userData['this_month_expenses'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-6 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                <p class="text-sm text-yellow-600 dark:text-yellow-400">Pending Expenses</p>
                <h4 class="text-2xl font-bold text-yellow-700 dark:text-yellow-300 mt-1">
                    {{ $userData['pending_expenses'] ?? 0 }} Items
                </h4>
            </div>
            <div class="p-6 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Net (Revenue - Expenses)</p>
                <h4 class="text-2xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    UGX {{ number_format(($userData['this_month_payments'] ?? 0) - ($userData['this_month_expenses'] ?? 0), 0) }}
                </h4>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('Teacher'))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">My Classes</p>
                <h4 class="text-xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    {{ $userData['classes_count'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">My Students</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    {{ $userData['total_students'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Today's Classes</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    {{ $userData['today_classes'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800">
                <p class="text-sm text-orange-600 dark:text-orange-400">Pending Assessments</p>
                <h4 class="text-xl font-bold text-orange-700 dark:text-orange-300 mt-1">
                    {{ $userData['pending_assessments'] ?? 0 }}
                </h4>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('Librarian'))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">Total Books</p>
                <h4 class="text-xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    {{ $userData['total_books'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Available Books</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    {{ $userData['available_books'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">Currently Issued</p>
                <h4 class="text-xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    {{ $userData['books_issued'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                <p class="text-sm text-red-600 dark:text-red-400">Overdue Books</p>
                <h4 class="text-xl font-bold text-red-700 dark:text-red-300 mt-1">
                    {{ $userData['overdue_books'] ?? 0 }}
                </h4>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('Accountant'))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">This Month Revenue</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    UGX {{ number_format($userData['this_month_revenue'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                <p class="text-sm text-red-600 dark:text-red-400">This Month Expenses</p>
                <h4 class="text-xl font-bold text-red-700 dark:text-red-300 mt-1">
                    UGX {{ number_format($userData['this_month_expenses'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Net Income</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    UGX {{ number_format($userData['net_income'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">Total Revenue (All Time)</p>
                <h4 class="text-xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    UGX {{ number_format($userData['total_revenue'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800">
                <p class="text-sm text-orange-600 dark:text-orange-400">Total Expenses (All Time)</p>
                <h4 class="text-xl font-bold text-orange-700 dark:text-orange-300 mt-1">
                    UGX {{ number_format($userData['total_expenses'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                <p class="text-sm text-yellow-600 dark:text-yellow-400">Pending Approvals</p>
                <h4 class="text-xl font-bold text-yellow-700 dark:text-yellow-300 mt-1">
                    {{ $userData['pending_approvals'] ?? 0 }}
                </h4>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('Parent'))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">My Children</p>
                <h4 class="text-xl font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    {{ $userData['my_children'] ?? 0 }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                <p class="text-sm text-yellow-600 dark:text-yellow-400">Total Pending Fees</p>
                <h4 class="text-xl font-bold text-yellow-700 dark:text-yellow-300 mt-1">
                    UGX {{ number_format($userData['total_pending_fees'] ?? 0, 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Children Enrolled</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    {{ $userData['my_children'] ?? 0 }}
                </h4>
            </div>
        </div>

        @if(isset($userData['children_list']) && $userData['children_list']->count() > 0)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h4 class="font-medium text-gray-700 dark:text-gray-200 mb-3">My Children</h4>
            <div class="space-y-2">
                @foreach($userData['children_list'] as $child)
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-800 dark:text-gray-100">{{ $child->first_name }} {{ $child->last_name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $child->class->class_name ?? 'N/A' }} - {{ $child->section->section_name ?? 'N/A' }}</p>
                    </div>
                    <a href="{{ route('students.show', $child) }}" class="text-[#be9a6c] hover:text-[#a68558] dark:text-[#d4b894]">
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endif

    @if(auth()->user()->hasRole('Student'))
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-lg bg-[#f5ede3] dark:bg-[#7a5f3a]/20 border border-[#d4b894] dark:border-[#8e7044]">
                <p class="text-sm text-[#be9a6c] dark:text-[#d4b894]">My Class</p>
                <h4 class="text-lg font-bold text-[#a68558] dark:text-[#d4b894] mt-1">
                    {{ $userData['my_class']->class_name ?? 'N/A' }} - {{ $userData['my_section']->section_name ?? 'N/A' }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                <p class="text-sm text-yellow-600 dark:text-yellow-400">Pending Fees</p>
                <h4 class="text-xl font-bold text-yellow-700 dark:text-yellow-300 mt-1">
                    {{ $currency }} {{ number_format($userData['pending_fees'] ?? 0) }}
                </h4>
            </div>
            <div class="p-4 rounded-lg bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565]">
                <p class="text-sm text-[#3b9b9b] dark:text-[#66b3b3]">Attendance</p>
                <h4 class="text-xl font-bold text-[#2d7a7a] dark:text-[#66b3b3] mt-1">
                    {{ $userData['attendance_percentage'] ?? 0 }}%
                </h4>
            </div>
        </div>
    @endif

    <!-- Charts - Show to Admin, Teacher, Bursar -->
    @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Teacher', 'Bursar']))
        @if(auth()->user()->hasRole('Bursar'))
            <!-- Bursar gets full-width chart -->
            <div class="rounded-lg bg-white dark:bg-gray-800 p-6 shadow">
                <h4 class="text-lg font-medium text-gray-600 dark:text-gray-300 mb-4">
                    Fees Collection Overview
                    @if($feesCollection['collection_percentage'] > 0)
                        <span class="text-sm text-[#3b9b9b] dark:text-[#66b3b3] ml-2">
                            ({{ $feesCollection['collection_percentage'] }}% collected)
                        </span>
                    @endif
                </h4>
                <div style="height: 350px; position: relative;">
                    <canvas id="feesChart"></canvas>
                </div>
            </div>
        @else
            <!-- Other roles get 2-column layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <!-- Student Enrollment Trend - Admin only -->
                @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
                <div class="rounded-lg bg-white dark:bg-gray-800 p-4 shadow">
                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-4">Student Enrollment Trend</h4>
                    <div style="height: 250px; position: relative;">
                        <canvas id="enrollmentChart"></canvas>
                    </div>
                </div>
                @endif

                <!-- Fees Collection Overview - Admin -->
                @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
                <div class="rounded-lg bg-white dark:bg-gray-800 p-4 shadow">
                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-4">
                        Fees Collection Overview
                        @if($feesCollection['collection_percentage'] > 0)
                            <span class="text-xs text-[#3b9b9b] dark:text-[#66b3b3] ml-2">
                                ({{ $feesCollection['collection_percentage'] }}% collected)
                            </span>
                        @endif
                    </h4>
                    <div style="height: 250px; position: relative;">
                        <canvas id="feesChart"></canvas>
                    </div>
                </div>
                @endif
            </div>
        @endif
    @endif

    <!-- Announcements & Quick Links -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Recent Announcements -->
        <div class="rounded-lg bg-white dark:bg-gray-800 p-4 shadow space-y-3">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-medium text-gray-700 dark:text-gray-200">Recent Announcements</h4>
                <a href="#" class="text-xs text-[#be9a6c] hover:text-[#be9a6c]">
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
                <a href="{{ route('students.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">group</span>
                    <p class="text-sm">Students</p>
                </a>
                @endcan

                @can('teachers.view')
                <a href="{{ route('teachers.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">co_present</span>
                    <p class="text-sm">Teachers</p>
                </a>
                @endcan

                @can('fees.view')
                <a href="{{ route('fees.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">payments</span>
                    <p class="text-sm">Fees</p>
                </a>
                @endcan

                @can('library.view')
                <a href="{{ route('library.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">menu_book</span>
                    <p class="text-sm">Library</p>
                </a>
                @endcan

                @can('attendance.view')
                <a href="{{ route('attendance.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">fact_check</span>
                    <p class="text-sm">Attendance</p>
                </a>
                @endcan

                @can('reports.academic')
                <a href="{{ route('reports.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">bar_chart</span>
                    <p class="text-sm">Reports</p>
                </a>
                @endcan

                @can('settings.view')
                <a href="{{ route('settings.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">settings</span>
                    <p class="text-sm">Settings</p>
                </a>
                @endcan

                <a href="{{ route('events.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">event</span>
                    <p class="text-sm">Events</p>
                </a>

                <a href="{{ route('timetable.index') }}"
                    class="flex flex-col items-center gap-1 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-[#f5ede3] dark:hover:bg-[#8e7044]/20 transition">
                    <span class="material-symbols-outlined text-[#be9a6c]">schedule</span>
                    <p class="text-sm">Timetable</p>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enrollment Trend Chart
    const enrollmentCanvas = document.getElementById('enrollmentChart');
    if (enrollmentCanvas) {
        const enrollmentCtx = enrollmentCanvas.getContext('2d');
        new Chart(enrollmentCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($enrollmentTrend['labels']) !!},
            datasets: [{
                label: 'Total Students',
                data: {!! json_encode($enrollmentTrend['data']) !!},
                borderColor: 'rgb(190, 154, 108)',
                backgroundColor: 'rgba(190, 154, 108, 0.1)',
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
    }

    // Fees Collection Chart
    const feesCanvas = document.getElementById('feesChart');
    if (feesCanvas) {
        const feesCtx = feesCanvas.getContext('2d');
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
    }
});
</script>
@endpush
@endsection