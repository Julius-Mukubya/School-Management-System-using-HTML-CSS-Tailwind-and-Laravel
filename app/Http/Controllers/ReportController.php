<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassModel;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\StudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function attendance(Request $request)
    {
        $classes = ClassModel::all();
        
        $query = Attendance::with(['student', 'class']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(50);

        // Summary statistics
        $totalPresent = Attendance::where('status', 'present')
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('date', '<=', $request->date_to))
            ->count();

        $totalAbsent = Attendance::where('status', 'absent')
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('date', '<=', $request->date_to))
            ->count();

        $totalLate = Attendance::where('status', 'late')
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('date', '<=', $request->date_to))
            ->count();

        return view('reports.attendance', compact('attendances', 'classes', 'totalPresent', 'totalAbsent', 'totalLate'));
    }

    public function academic(Request $request)
    {
        $classes = ClassModel::all();
        
        $query = Grade::with(['student.class', 'student.section', 'assessment']);

        if ($request->filled('class_id')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        $grades = $query->orderBy('created_at', 'desc')->paginate(50);

        // Calculate statistics
        $averageGrade = Grade::when($request->filled('class_id'), function($q) use ($request) {
                $q->whereHas('student', function($sq) use ($request) {
                    $sq->where('class_id', $request->class_id);
                });
            })
            ->avg('marks_obtained');

        $topPerformers = Student::select(
                'students.id',
                'students.first_name',
                'students.last_name',
                'students.admission_number',
                DB::raw('AVG(grades.marks_obtained) as average_marks')
            )
            ->join('grades', 'students.id', '=', 'grades.student_id')
            ->when($request->filled('class_id'), fn($q) => $q->where('students.class_id', $request->class_id))
            ->groupBy('students.id', 'students.first_name', 'students.last_name', 'students.admission_number')
            ->orderBy('average_marks', 'desc')
            ->limit(10)
            ->get();

        return view('reports.academic', compact('grades', 'classes', 'averageGrade', 'topPerformers'));
    }

    public function financial(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();

        // Total fees expected
        $totalExpected = StudentFee::when($request->filled('date_from'), fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->sum('amount');

        // Total collected
        $totalCollected = Payment::when($request->filled('date_from'), fn($q) => $q->whereDate('payment_date', '>=', $dateFrom))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('payment_date', '<=', $dateTo))
            ->sum('amount_paid');

        // Outstanding balance
        $totalOutstanding = StudentFee::sum('balance');

        // Recent payments
        $recentPayments = Payment::with(['student', 'studentFee.feeStructure'])
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('payment_date', '>=', $dateFrom))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('payment_date', '<=', $dateTo))
            ->orderBy('payment_date', 'desc')
            ->paginate(20);

        // Defaulters
        $defaulters = StudentFee::with(['student', 'feeStructure'])
            ->where('balance', '>', 0)
            ->orderBy('balance', 'desc')
            ->limit(10)
            ->get();

        return view('reports.financial', compact(
            'totalExpected',
            'totalCollected',
            'totalOutstanding',
            'recentPayments',
            'defaulters',
            'dateFrom',
            'dateTo'
        ));
    }

    public function students(Request $request)
    {
        $classes = ClassModel::all();
        
        $query = Student::with(['class', 'section']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->orderBy('first_name')->paginate(50);

        // Statistics
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $inactiveStudents = Student::where('status', 'inactive')->count();

        $studentsByClass = Student::select('class_id', DB::raw('count(*) as total'))
            ->groupBy('class_id')
            ->with('class')
            ->get();

        return view('reports.students', compact(
            'students',
            'classes',
            'totalStudents',
            'activeStudents',
            'inactiveStudents',
            'studentsByClass'
        ));
    }
}
