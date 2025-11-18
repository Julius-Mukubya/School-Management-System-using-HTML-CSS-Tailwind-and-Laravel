@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('expenses.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Expenses
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Expense Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="bg-gradient-to-r from-[#be9a6c] to-[#a68558] p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold">{{ $expense->expense_category }}</h2>
                    <p class="text-[#e8dcc8] mt-1">{{ $expense->date->format('F d, Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold">UGX {{ number_format($expense->amount, 0) }}</p>
                    @if($expense->status === 'pending')
                        <span class="px-3 py-1 text-sm rounded-full bg-yellow-500 text-white">Pending</span>
                    @elseif($expense->status === 'approved')
                        <span class="px-3 py-1 text-sm rounded-full bg-[#3b9b9b] text-white">Approved</span>
                    @elseif($expense->status === 'rejected')
                        <span class="px-3 py-1 text-sm rounded-full bg-red-500 text-white">Rejected</span>
                    @else
                        <span class="px-3 py-1 text-sm rounded-full bg-[#be9a6c] text-white">Paid</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Category</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $expense->expense_category }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Amount</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">UGX {{ number_format($expense->amount, 0) }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Date</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $expense->date->format('F d, Y') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100 capitalize">{{ $expense->status }}</p>
                </div>

                @if($expense->vendor_name)
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Vendor</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $expense->vendor_name }}</p>
                </div>
                @endif

                @if($expense->receipt_number)
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Receipt Number</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $expense->receipt_number }}</p>
                </div>
                @endif

                @if($expense->approvedBy)
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Approved By</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $expense->approvedBy->name }}</p>
                </div>
                @endif
            </div>

            @if($expense->description)
            <div class="mb-6">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Description</p>
                <p class="text-gray-800 dark:text-gray-100">{{ $expense->description }}</p>
            </div>
            @endif

            <div class="flex flex-wrap gap-3">
                @can('expenses.edit')
                <a href="{{ route('expenses.edit', $expense) }}" 
                   class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit
                </a>
                @endcan

                @can('expenses.approve')
                @if($expense->status === 'pending')
                <form action="{{ route('expenses.approve', $expense) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">check_circle</span>
                        Approve
                    </button>
                </form>

                <form action="{{ route('expenses.reject', $expense) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">cancel</span>
                        Reject
                    </button>
                </form>
                @endif

                @if($expense->status === 'approved')
                <form action="{{ route('expenses.mark-paid', $expense) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">paid</span>
                        Mark as Paid
                    </button>
                </form>
                @endif
                @endcan

                @can('expenses.delete')
                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this expense?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">delete</span>
                        Delete
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
