<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use App\Models\StudentFee;
use App\Models\Payment;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\AcademicYear;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FeeController extends Controller
{
    /**
     * Display fee structures
     */
    public function index(Request $request)
    {
        $query = FeeStructure::with(['class', 'academicYear', 'term']);

        // Filter by academic year
        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        // Filter by term
        if ($request->filled('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $feeStructures = $query->orderBy('created_at', 'desc')->paginate(15);
        $classes = ClassModel::orderBy('level')->get();
        $academicYears = AcademicYear::orderBy('year_name', 'desc')->get();
        $terms = Term::all();

        return view('fees.index', compact('feeStructures', 'classes', 'academicYears', 'terms'));
    }

    /**
     * Show create fee structure form
     */
    public function create()
    {
        $classes = ClassModel::orderBy('level')->get();
        $academicYears = AcademicYear::orderBy('year_name', 'desc')->get();
        $terms = Term::all();

        return view('fees.create', compact('classes', 'academicYears', 'terms'));
    }

    /**
     * Store fee structure
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'term_id' => 'required|exists:terms,id',
            'fee_type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'description' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $feeStructure = FeeStructure::create($validated);

            // Auto-generate fees for all students in this class
            if ($request->has('generate_for_students')) {
                $this->generateStudentFees($feeStructure);
            }

            DB::commit();

            return redirect()
                ->route('fees.index')
                ->with('success', 'Fee structure created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to create fee structure: ' . $e->getMessage());
        }
    }

    /**
     * Show fee structure details
     */
    public function show(FeeStructure $fee)
    {
        $fee->load(['class', 'academicYear', 'term', 'studentFees.student']);

        $totalExpected = $fee->studentFees()->sum('amount');
        $totalPaid = $fee->studentFees()->sum('amount_paid');

        $stats = [
            'total_students' => $fee->studentFees()->count(),
            'total_expected' => $totalExpected,
            'total_paid' => $totalPaid,
            'total_pending' => $totalExpected - $totalPaid, // Expected - Collected
        ];

        return view('fees.show', compact('fee', 'stats'));
    }

    /**
     * Generate fees for students
     */
    public function generateStudentFees(FeeStructure $feeStructure)
    {
        $students = Student::where('class_id', $feeStructure->class_id)
            ->where('status', 'active')
            ->get();

        foreach ($students as $student) {
            StudentFee::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'fee_structure_id' => $feeStructure->id,
                ],
                [
                    'amount' => $feeStructure->amount,
                    'amount_paid' => 0,
                    'balance' => $feeStructure->amount,
                    'status' => 'pending',
                ]
            );
        }

        return $students->count();
    }

    /**
     * View student fees
     */
    public function studentFees(Request $request)
    {
        $query = StudentFee::with(['student', 'feeStructure.class', 'feeStructure.term']);

        // Search by student
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->whereHas('feeStructure', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        $studentFees = $query->paginate(20);
        $classes = ClassModel::orderBy('level')->get();

        // Recalculate balances for all student fees to ensure accuracy
        foreach ($studentFees as $fee) {
            $calculatedBalance = $fee->amount - $fee->amount_paid;
            if ($fee->balance != $calculatedBalance) {
                $fee->balance = $calculatedBalance;
                $fee->save();
            }
        }

        // Calculate summary statistics using raw SQL for accuracy
        $stats = [
            'total_fees' => StudentFee::sum('amount'),
            'total_paid' => StudentFee::sum('amount_paid'),
            'total_pending' => StudentFee::selectRaw('SUM(amount - amount_paid) as total_pending')->first()->total_pending ?? 0,
            'defaulters' => StudentFee::whereRaw('amount - amount_paid > 0')->count(),
        ];

        return view('fees.student-fees', compact('studentFees', 'classes', 'stats'));
    }

    /**
     * Show payment form
     */
    public function showPaymentForm(Student $student)
    {
        $pendingFees = StudentFee::with(['feeStructure.term', 'feeStructure.academicYear', 'feeStructure.class'])
            ->where('student_id', $student->id)
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->get();

        $paymentHistory = Payment::with(['studentFee.feeStructure.term', 'studentFee.feeStructure.academicYear'])
            ->where('student_id', $student->id)
            ->orderBy('payment_date', 'desc')
            ->take(10)
            ->get();

        return view('fees.payment-form', compact('student', 'pendingFees', 'paymentHistory'));
    }

    /**
     * Record payment
     */
    public function recordPayment(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_fee_id' => 'required|exists:student_fees,id',
            'amount_paid' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque,card',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $studentFee = StudentFee::findOrFail($validated['student_fee_id']);

            // Check if amount exceeds balance
            if ($validated['amount_paid'] > $studentFee->balance) {
                return back()
                    ->withInput()
                    ->with('error', 'Payment amount cannot exceed balance!');
            }

            // Create payment record
            $payment = Payment::create([
                'student_id' => $student->id,
                'student_fee_id' => $studentFee->id,
                'amount_paid' => $validated['amount_paid'],
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'transaction_id' => 'TXN' . time() . rand(1000, 9999),
                'reference_number' => $validated['reference_number'],
                'received_by' => auth()->id(),
                'notes' => $validated['notes'],
            ]);

            // Update student fee
            $studentFee->amount_paid += $validated['amount_paid'];
            $studentFee->balance = $studentFee->amount - $studentFee->amount_paid;

            // Update status
            if ($studentFee->balance == 0) {
                $studentFee->status = 'paid';
            } elseif ($studentFee->amount_paid > 0) {
                $studentFee->status = 'partial';
            }

            $studentFee->save();

            DB::commit();

            return redirect()
                ->route('fees.payment-form', $student)
                ->with('success', 'Payment recorded successfully! Transaction ID: ' . $payment->transaction_id);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }

    /**
     * Print payment receipt
     */
    public function printReceipt(Payment $payment)
    {
        $payment->load(['student', 'studentFee.feeStructure', 'receivedBy']);

        return view('fees.receipt', compact('payment'));
    }

    /**
     * Fee defaulters report
     */
    public function defaulters(Request $request)
    {
        $query = StudentFee::with(['student', 'feeStructure.class', 'feeStructure.term'])
            ->whereIn('status', ['pending', 'partial', 'overdue']);

        // Filter by class
        if ($request->filled('class_id')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        // Filter by minimum balance
        if ($request->filled('min_balance')) {
            $query->where('balance', '>=', $request->min_balance);
        }

        $defaulters = $query->orderBy('balance', 'desc')->paginate(20);
        $classes = ClassModel::orderBy('level')->get();

        $totalPending = $defaulters->sum('balance');

        return view('fees.defaulters', compact('defaulters', 'classes', 'totalPending'));
    }

    /**
     * Financial reports
     */
    public function reports(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        // Payment collections
        $collections = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->selectRaw('DATE(payment_date) as date, SUM(amount_paid) as total, payment_method')
            ->groupBy('date', 'payment_method')
            ->orderBy('date', 'desc')
            ->get();

        // Summary by payment method
        $methodSummary = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->selectRaw('payment_method, SUM(amount_paid) as total, COUNT(*) as count')
            ->groupBy('payment_method')
            ->get();

        // Class-wise collection
        $classCollection = DB::table('payments')
            ->join('student_fees', 'payments.student_fee_id', '=', 'student_fees.id')
            ->join('fee_structures', 'student_fees.fee_structure_id', '=', 'fee_structures.id')
            ->join('classes', 'fee_structures.class_id', '=', 'classes.id')
            ->whereBetween('payments.payment_date', [$startDate, $endDate])
            ->selectRaw('classes.class_name, SUM(payments.amount_paid) as total, COUNT(*) as transactions')
            ->groupBy('classes.id', 'classes.class_name')
            ->orderBy('total', 'desc')
            ->get();

        $totalCollected = Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount_paid');

        return view('fees.reports', compact(
            'collections',
            'methodSummary',
            'classCollection',
            'totalCollected',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Export payments
     */
    public function exportPayments(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $payments = Payment::with(['student', 'studentFee.feeStructure', 'receivedBy'])
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->orderBy('payment_date', 'desc')
            ->get();

        $filename = 'payments_' . $startDate . '_to_' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Date',
                'Transaction ID',
                'Student Name',
                'Admission No.',
                'Fee Type',
                'Amount Paid',
                'Payment Method',
                'Reference',
                'Received By'
            ]);

            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->payment_date->format('Y-m-d'),
                    $payment->transaction_id,
                    $payment->student->first_name . ' ' . $payment->student->last_name,
                    $payment->student->admission_number,
                    $payment->studentFee->feeStructure->fee_type ?? 'N/A',
                    $payment->amount_paid,
                    ucfirst($payment->payment_method),
                    $payment->reference_number ?? '-',
                    $payment->receivedBy->username ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}