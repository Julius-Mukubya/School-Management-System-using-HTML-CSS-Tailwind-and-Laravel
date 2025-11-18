@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('fees.index') }}" class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Fee Structure Details</h1>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $fee->fee_type }}</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            @can('fees.edit')
            <a href="#" 
               class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit
            </a>
            @endcan
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">print</span>
                Print
            </button>
        </div>
    </div>

    <!-- Fee Structure Info -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Class</p>
                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-1">
                    {{ $fee->class->class_name }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Academic Year</p>
                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-1">
                    {{ $fee->academicYear->year_name }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Term</p>
                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-1">
                    {{ $fee->term->term_name }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Amount</p>
                <p class="text-lg font-semibold text-[#3b9b9b] mt-1">
                    {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->amount) }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Due Date</p>
                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-1">
                    {{ \Carbon\Carbon::parse($fee->due_date)->format('M d, Y') }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Fee Type</p>
                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-1">
                    {{ $fee->fee_type }}
                </p>
            </div>
            @if($fee->description)
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 dark:text-gray-400">Description</p>
                <p class="text-sm text-gray-900 dark:text-gray-100 mt-1">
                    {{ $fee->description }}
                </p>
            </div>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">
                        {{ $stats['total_students'] }}
                    </h3>
                </div>
                <div class="w-12 h-12 bg-[#e8dcc8] dark:bg-[#7a5f3a] rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#be9a6c] dark:text-[#c9a87e]">group</span>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Expected</p>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mt-1">
                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['total_expected']) }}
                    </h3>
                </div>
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600 dark:text-purple-300">account_balance_wallet</span>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Collected</p>
                    <h3 class="text-xl font-bold text-[#3b9b9b] mt-1">
                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['total_paid']) }}
                    </h3>
                </div>
                <div class="w-12 h-12 bg-[#cce9e9] dark:bg-green-900 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#3b9b9b] dark:text-[#66b3b3]">check_circle</span>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pending</p>
                    <h3 class="text-xl font-bold text-red-600 mt-1">
                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['total_pending']) }}
                    </h3>
                </div>
                <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600 dark:text-red-300">pending</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Collection Progress -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Collection Progress</h3>
        <div class="relative">
            @php
                $percentage = $stats['total_expected'] > 0 ? ($stats['total_paid'] / $stats['total_expected']) * 100 : 0;
            @endphp
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-6">
                <div class="bg-[#3b9b9b] h-6 rounded-full flex items-center justify-center text-white text-xs font-medium" 
                     style="width: {{ $percentage }}%">
                    {{ number_format($percentage, 1) }}%
                </div>
            </div>
        </div>
    </div>

    <!-- Student Fees Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">Student Fees</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Amount</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Paid</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Balance</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($fee->studentFees as $studentFee)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center">
                                    <span class="text-[#be9a6c] dark:text-[#c9a87e] text-xs font-semibold">
                                        {{ substr($studentFee->student->first_name, 0, 1) }}{{ substr($studentFee->student->last_name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $studentFee->student->first_name }} {{ $studentFee->student->last_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $studentFee->student->admission_number }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($studentFee->amount) }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium text-[#3b9b9b]">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($studentFee->amount_paid) }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium text-red-600">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($studentFee->balance) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($studentFee->status == 'paid')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                    Paid
                                </span>
                            @elseif($studentFee->status == 'partial')
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                    Partial
                                </span>
                            @elseif($studentFee->status == 'overdue')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                    Overdue
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                                    Pending
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                @if($studentFee->status != 'paid')
                                <a href="{{ route('fees.payment-form', $studentFee->student) }}" 
                                   class="text-[#3b9b9b] hover:text-[#256565] dark:text-[#66b3b3]" 
                                   title="Record Payment">
                                    <span class="material-symbols-outlined text-sm">payments</span>
                                </a>
                                @endif
                                <a href="{{ route('students.show', $studentFee->student) }}" 
                                   class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" 
                                   title="View Student">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            No students assigned to this fee structure
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection