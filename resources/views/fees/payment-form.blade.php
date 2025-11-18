@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <h1 class="text-2xl font-bold mb-6">
        Record Payment: {{ $student->first_name }} {{ $student->last_name }}
    </h1>
    
    <!-- Pending Fees -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="font-semibold mb-4">Pending Fees</h3>
        @forelse($pendingFees as $fee)
        <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-medium">{{ $fee->feeStructure->fee_type }}</p>
                    <p class="text-sm text-gray-500">
                        {{ $fee->feeStructure->term->term_name }} - {{ $fee->feeStructure->academicYear->year_name }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-lg font-bold text-red-600">
                        UGX {{ number_format($fee->balance) }}
                    </p>
                    <p class="text-sm text-gray-500">Balance</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500">No pending fees</p>
        @endforelse
    </div>
    
    <!-- Payment Form -->
    <form action="{{ route('fees.record-payment', $student) }}" method="POST" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Select Fee -->
            <div>
                <label class="block text-sm font-medium mb-1">Select Fee <span class="text-red-500">*</span></label>
                <select name="student_fee_id" required class="w-full px-3 py-2 border rounded-lg">
                    @foreach($pendingFees as $fee)
                        <option value="{{ $fee->id }}">
                            {{ $fee->feeStructure->fee_type }} - UGX {{ number_format($fee->balance) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium mb-1">Amount Paid <span class="text-red-500">*</span></label>
                <input type="number" name="amount_paid" step="0.01" min="1" required 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <!-- Payment Date -->
            <div>
                <label class="block text-sm font-medium mb-1">Payment Date <span class="text-red-500">*</span></label>
                <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <!-- Payment Method -->
            <div>
                <label class="block text-sm font-medium mb-1">Payment Method <span class="text-red-500">*</span></label>
                <select name="payment_method" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="mobile_money">Mobile Money</option>
                    <option value="cheque">Cheque</option>
                    <option value="card">Card</option>
                </select>
            </div>
            
            <!-- Reference Number -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Reference Number</label>
                <input type="text" name="reference_number" class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <!-- Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
        </div>
        
        <div class="mt-6 flex gap-4">
            <button type="submit" class="px-6 py-2 bg-[#3b9b9b] text-white rounded-lg hover:bg-[#2d7a7a]">
                Record Payment
            </button>
            <a href="{{ route('fees.student-fees') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Cancel
            </a>
        </div>
    </form>
    
    <!-- Payment History -->
    @if($paymentHistory->count() > 0)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mt-6">
        <h3 class="font-semibold mb-4">Recent Payments</h3>
        <div class="space-y-3">
            @foreach($paymentHistory as $payment)
            <div class="flex justify-between items-center border-b pb-3">
                <div>
                    <p class="font-medium">{{ $payment->studentFee->feeStructure->fee_type }}</p>
                    <p class="text-sm text-gray-500">
                        {{ $payment->payment_date->format('M d, Y') }} - {{ ucfirst($payment->payment_method) }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-[#3b9b9b]">UGX {{ number_format($payment->amount_paid) }}</p>
                    <a href="{{ route('fees.receipt', $payment) }}" target="_blank" class="text-xs text-[#be9a6c] hover:underline">
                        Print Receipt
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection