@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Fee Defaulters</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Students with pending or partial payments</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('fees.student-fees') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to Fees
            </a>
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">print</span>
                Print
            </button>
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

    <!-- Summary Card -->
    <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg shadow p-6 mb-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-100 text-sm">Total Pending Amount</p>
                <h2 class="text-3xl font-bold mt-1">
                    {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($totalPending) }}
                </h2>
                <p class="text-red-100 text-sm mt-2">From {{ $defaulters->total() }} students</p>
            </div>
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-4xl">warning</span>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('fees.defaulters') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Class Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Filter by Class</label>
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

            <!-- Minimum Balance Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Minimum Balance</label>
                <input type="number" 
                       name="min_balance" 
                       value="{{ request('min_balance') }}"
                       placeholder="e.g., 50000"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- Actions -->
            <div class="flex items-end gap-2">
                <button type="submit" 
                        class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">filter_list</span>
                    Apply Filters
                </button>
                <a href="{{ route('fees.defaulters') }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Defaulters Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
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
                    @forelse($defaulters as $index => $fee)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                            {{ $defaulters->firstItem() + $index }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center">
                                    <span class="text-red-600 dark:text-red-300 text-sm font-semibold">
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
                                    @if($fee->student->parent_phone)
                                    <p class="text-xs text-[#be9a6c] dark:text-[#be9a6c]">
                                        📞 {{ $fee->student->parent_phone }}
                                    </p>
                                    @endif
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
                        <td class="px-4 py-3 text-right">
                            <span class="text-sm font-bold text-red-600">
                                {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($fee->balance) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($fee->status == 'overdue')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 font-medium">
                                    Overdue
                                </span>
                            @elseif($fee->status == 'partial')
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 font-medium">
                                    Partial
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300 font-medium">
                                    Pending
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('fees.payment-form', $fee->student) }}" 
                                   class="text-[#3b9b9b] hover:text-[#256565] dark:text-[#66b3b3]" 
                                   title="Record Payment">
                                    <span class="material-symbols-outlined text-sm">payments</span>
                                </a>
                                <a href="{{ route('students.show', $fee->student) }}" 
                                   class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" 
                                   title="View Student">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                                @if($fee->student->parent_email)
                                <a href="mailto:{{ $fee->student->parent_email }}" 
                                   class="text-purple-600 hover:text-purple-800 dark:text-purple-400" 
                                   title="Send Email">
                                    <span class="material-symbols-outlined text-sm">mail</span>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <span class="material-symbols-outlined text-6xl text-[#3b9b9b] mb-3">check_circle</span>
                                <p class="text-lg font-medium">No fee defaulters found!</p>
                                <p class="text-sm">All students are up to date with their payments.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($defaulters->count() > 0)
                <tfoot class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-gray-100">
                            Total Pending:
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-red-600">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($totalPending) }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $defaulters->links() }}
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-4 border border-red-200 dark:border-red-800">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-red-600 dark:text-red-400 text-3xl">warning</span>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Overdue Payments</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $defaulters->where('status', 'overdue')->count() }}
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4 border border-yellow-200 dark:border-yellow-800">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400 text-3xl">pending</span>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Partial Payments</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $defaulters->where('status', 'partial')->count() }}
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-4 border border-orange-200 dark:border-orange-800">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-orange-600 dark:text-orange-400 text-3xl">schedule</span>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Pending Payments</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $defaulters->where('status', 'pending')->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection