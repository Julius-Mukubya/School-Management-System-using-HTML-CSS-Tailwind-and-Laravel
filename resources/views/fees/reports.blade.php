@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Financial Reports</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Fee collection and payment reports</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('fees.student-fees') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to Fees
            </a>
            <a href="{{ route('fees.export-payments', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span>
                Export CSV
            </a>
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">print</span>
                Print
            </button>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('fees.reports') }}" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date</label>
                <input type="date" 
                       name="start_date" 
                       value="{{ $startDate }}"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date</label>
                <input type="date" 
                       name="end_date" 
                       value="{{ $endDate }}"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>
            <div class="flex gap-2">
                <button type="submit" 
                        class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">filter_alt</span>
                    Generate Report
                </button>
                <a href="{{ route('fees.reports') }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Total Collection Card -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 mb-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm">Total Collections</p>
                <h2 class="text-4xl font-bold mt-1">
                    {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($totalCollected) }}
                </h2>
                <p class="text-green-100 text-sm mt-2">
                    From {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                </p>
            </div>
            <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-5xl">account_balance_wallet</span>
            </div>
        </div>
    </div>

    <!-- Payment Method Summary -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">Payment Methods Summary</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach($methodSummary as $method)
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
                    <div class="flex items-center justify-between mb-2">
                        <span class="material-symbols-outlined text-[#be9a6c] dark:text-[#be9a6c]">
                            @if($method->payment_method == 'cash')
                                payments
                            @elseif($method->payment_method == 'mobile_money')
                                smartphone
                            @elseif($method->payment_method == 'bank_transfer')
                                account_balance
                            @elseif($method->payment_method == 'card')
                                credit_card
                            @else
                                receipt
                            @endif
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $method->count }} txns</span>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">{{ ucwords(str_replace('_', ' ', $method->payment_method)) }}</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-gray-100">
                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($method->total) }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Class-wise Collection -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">Class-wise Collections</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Class</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Transactions</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Amount Collected</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">% of Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($classCollection as $collection)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                {{ $collection->class_name }}
                            </p>
                        </td>
                        <td class="px-4 py-3 text-right text-sm text-gray-900 dark:text-gray-100">
                            {{ $collection->transactions }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <p class="text-sm font-semibold text-[#3b9b9b]">
                                {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($collection->total) }}
                            </p>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @php
                                $percentage = $totalCollected > 0 ? ($collection->total / $totalCollected) * 100 : 0;
                            @endphp
                            <div class="flex items-center justify-end gap-2">
                                <div class="w-20 bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                    <div class="bg-[#3b9b9b] h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-xs text-gray-600 dark:text-gray-400">{{ number_format($percentage, 1) }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            No collections found for this period
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($classCollection->count() > 0)
                <tfoot class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-100">Total</td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-gray-100">
                            {{ $classCollection->sum('transactions') }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-[#3b9b9b]">
                            {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($classCollection->sum('total')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-gray-100">100%</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Daily Collections -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">Daily Collections Breakdown</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Payment Method</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($collections->groupBy('date') as $date => $dateCollections)
                        @php
                            $dateTotal = $dateCollections->sum('total');
                        @endphp
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <td class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-100" colspan="2">
                                {{ \Carbon\Carbon::parse($date)->format('l, F d, Y') }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-gray-100">
                                {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($dateTotal) }}
                            </td>
                        </tr>
                        @foreach($dateCollections as $collection)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 pl-8"></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <span class="material-symbols-outlined text-sm">
                                        @if($collection->payment_method == 'cash')
                                            payments
                                        @elseif($collection->payment_method == 'mobile_money')
                                            smartphone
                                        @elseif($collection->payment_method == 'bank_transfer')
                                            account_balance
                                        @elseif($collection->payment_method == 'card')
                                            credit_card
                                        @else
                                            receipt
                                        @endif
                                    </span>
                                    {{ ucwords(str_replace('_', ' ', $collection->payment_method)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-sm text-[#3b9b9b] font-medium">
                                {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($collection->total) }}
                            </td>
                        </tr>
                        @endforeach
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            No payment collections found for the selected period
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
        <div class="bg-[#f5ede3] dark:bg-[#7a5f3a]/20 rounded-lg p-4 border border-[#d4b894] dark:border-[#8e7044]">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[#be9a6c] dark:text-[#be9a6c] text-3xl">receipt_long</span>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Transactions</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $methodSummary->sum('count') }}
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-[#e6f4f4] dark:bg-[#1f5555]/20 rounded-lg p-4 border border-[#99d6d6] dark:border-[#256565]">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[#3b9b9b] dark:text-[#66b3b3] text-3xl">trending_up</span>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Average per Day</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                        @php
                            $days = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1;
                            $avgPerDay = $days > 0 ? $totalCollected / $days : 0;
                        @endphp
                        {{ get_setting('currency_symbol', 'UGX') }} {{ number_format($avgPerDay) }}
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4 border border-purple-200 dark:border-purple-800">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-purple-600 dark:text-purple-400 text-3xl">school</span>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Classes Involved</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $classCollection->count() }}
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-4 border border-orange-200 dark:border-orange-800">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-orange-600 dark:text-orange-400 text-3xl">calendar_month</span>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Days in Period</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $days ?? 1 }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection