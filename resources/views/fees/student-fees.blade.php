@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Student Fees</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage student fee payments</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('fees.defaulters') }}" 
               class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">warning</span>
                Defaulters
            </a>
            <a href="{{ route('fees.reports') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">bar_chart</span>
                Reports
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Fees</p>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">
                {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['total_fees']) }}
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Paid</p>
            <h3 class="text-2xl font-bold text-[#3b9b9b] mt-1">
                {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['total_paid']) }}
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Pending</p>
            <h3 class="text-2xl font-bold text-red-600 mt-1">
                {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($stats['total_pending']) }}
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Defaulters</p>
            <h3 class="text-2xl font-bold text-orange-600 mt-1">
                {{ $stats['defaulters'] }}
            </h3>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('fees.student-fees') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search student..." 
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- Status Filter -->
            <div>
                <select name="status" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
            </div>

            <!-- Class Filter -->
            <div>
                <select name="class_id" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
                <button type="submit" 
                        class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">search</span>
                    Search
                </button>
                <a href="{{ route('fees.student-fees') }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Student Fees Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Class</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Fee Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Term</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Amount</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Paid</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Balance</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($studentFees as $fee)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center">
                                    <span class="text-[#be9a6c] dark:text-[#c9a87e] text-xs font-semibold">
                                        {{ substr($fee->student->first_name, 0, 1) }}{{ substr($fee->student->last_name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $fee->student->first_name }} {{ $fee->student->last_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $fee->student->admission_number }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $fee->feeStructure->class->class_name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $fee->feeStructure->fee_type ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $fee->feeStructure->term->term_name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->amount) }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium text-[#3b9b9b]">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->amount_paid) }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium text-red-600">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->balance) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($fee->status == 'paid')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                    Paid
                                </span>
                            @elseif($fee->status == 'partial')
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                    Partial
                                </span>
                            @elseif($fee->status == 'overdue')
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
                                @if($fee->status != 'paid')
                                <a href="{{ route('fees.payment-form', $fee->student) }}" 
                                   class="text-[#3b9b9b] hover:text-[#256565] dark:text-[#66b3b3]" 
                                   title="Record Payment">
                                    <span class="material-symbols-outlined text-sm">payments</span>
                                </a>
                                @endif
                                <a href="{{ route('students.show', $fee->student) }}" 
                                   class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" 
                                   title="View Student">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            No student fees found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $studentFees->links() }}
        </div>
    </div>
</div>
@endsection