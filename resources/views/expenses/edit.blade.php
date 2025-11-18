@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('expenses.show', $expense) }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Expense
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit Expense</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update expense information</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('expenses.update', $expense) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="expense_category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select name="expense_category" id="expense_category" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                        <option value="">Select Category</option>
                        @foreach($categories as $key => $category)
                            <option value="{{ $key }}" {{ old('expense_category', $expense->expense_category) == $key ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                    @error('expense_category')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Amount <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="amount" id="amount" step="1" min="0" value="{{ old('amount', $expense->amount) }}" required
                           placeholder="Enter amount in UGX"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('amount')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date" id="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="vendor_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Vendor Name
                    </label>
                    <input type="text" name="vendor_name" id="vendor_name" value="{{ old('vendor_name', $expense->vendor_name) }}"
                           placeholder="e.g., ABC Supplies"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('vendor_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="receipt_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Receipt Number
                    </label>
                    <input type="text" name="receipt_number" id="receipt_number" value="{{ old('receipt_number', $expense->receipt_number) }}"
                           placeholder="e.g., RCP-2024-001"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('receipt_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4"
                              placeholder="Enter expense details..."
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">{{ old('description', $expense->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" 
                        class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Update Expense
                </button>
                <a href="{{ route('expenses.show', $expense) }}" 
                   class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
