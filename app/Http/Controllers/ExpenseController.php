<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('approvedBy');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('expense_category', $request->category);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('vendor_name', 'like', '%' . $request->search . '%')
                  ->orWhere('receipt_number', 'like', '%' . $request->search . '%');
            });
        }

        $expenses = $query->orderBy('date', 'desc')->paginate(15);

        // Statistics
        $stats = [
            'total_expenses' => Expense::sum('amount'),
            'pending_count' => Expense::where('status', 'pending')->count(),
            'approved_count' => Expense::where('status', 'approved')->count(),
            'paid_count' => Expense::where('status', 'paid')->count(),
            'this_month' => Expense::whereMonth('date', now()->month)
                                   ->whereYear('date', now()->year)
                                   ->sum('amount'),
        ];

        $categories = $this->getCategories();

        return view('expenses.index', compact('expenses', 'stats', 'categories'));
    }

    public function create()
    {
        $categories = $this->getCategories();
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'vendor_name' => 'nullable|string|max:255',
            'receipt_number' => 'nullable|string|max:255',
        ]);

        $validated['status'] = 'pending';

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense recorded successfully!');
    }

    public function show(Expense $expense)
    {
        $expense->load('approvedBy');
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $categories = $this->getCategories();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'expense_category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'vendor_name' => 'nullable|string|max:255',
            'receipt_number' => 'nullable|string|max:255',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully!');
    }

    public function approve(Expense $expense)
    {
        $expense->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->back()
            ->with('success', 'Expense approved successfully!');
    }

    public function reject(Expense $expense)
    {
        $expense->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->back()
            ->with('success', 'Expense rejected!');
    }

    public function markAsPaid(Expense $expense)
    {
        if ($expense->status !== 'approved') {
            return redirect()->back()
                ->with('error', 'Only approved expenses can be marked as paid!');
        }

        $expense->update(['status' => 'paid']);

        return redirect()->back()
            ->with('success', 'Expense marked as paid!');
    }

    private function getCategories()
    {
        return [
            'Salaries' => 'Salaries',
            'Utilities' => 'Utilities',
            'Maintenance' => 'Maintenance',
            'Supplies' => 'Supplies',
            'Transport' => 'Transport',
            'Catering' => 'Catering',
            'Medical' => 'Medical',
            'Technology' => 'Technology',
            'Events' => 'Events',
            'Insurance' => 'Insurance',
            'Marketing' => 'Marketing',
            'Other' => 'Other',
        ];
    }
}
