<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\Payment;
use App\Models\Announcement;
use App\Models\Setting;
use App\Models\AcademicYear;
use App\Models\Term;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index()
    {
        // Get current academic year and term
        $currentAcademicYear = AcademicYear::where('is_current', true)->first();
        $currentTerm = $currentAcademicYear ? 
            Term::where('academic_year_id', $currentAcademicYear->id)
                ->whereDate('start_date', '<=', now())
                ->whereDate('end_date', '>=', now())
                ->first() 
            : null;

        // Statistics Cards
        $stats = [
            'total_students' => Student::where('status', 'active')->count(),
            'total_teachers' => Teacher::where('status', 'active')->count(),
            'total_classes' => Section::count(), // Total sections (classes with sections)
            'total_revenue' => $this->calculateTotalRevenue(),
        ];

        // Get enrollment trend data (last 6 months)
        $enrollmentTrend = $this->getEnrollmentTrend();

        // Get fees collection overview (current term or year)
        $feesCollection = $this->getFeesCollectionOverview($currentTerm);

        // Get recent announcements (last 5)
        $announcements = Announcement::where('is_active', true)
            ->where('date', '<=', now())
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();

        // Get school settings
        $schoolName = Setting::where('setting_key', 'school_name')->value('setting_value') ?? 'School Management System';
        $currency = Setting::where('setting_key', 'currency_symbol')->value('setting_value') ?? 'UGX';


        // Additional dashboard data based on user role
        $userData = $this->getUserSpecificData();

        return view('dashboard', compact(
            'stats',
            'enrollmentTrend',
            'feesCollection',
            'announcements',
            'schoolName',
            'currency',
            'userData',
            'currentAcademicYear',
            'currentTerm'
        ));
    }

    /**
     * Calculate total revenue
     */
    private function calculateTotalRevenue()
    {
        // Get current academic year
        $currentAcademicYear = AcademicYear::where('is_current', true)->first();
        
        if (!$currentAcademicYear) {
            return 0;
        }

        // Sum all payments for current academic year
        $revenue = Payment::whereHas('studentFee.feeStructure', function($query) use ($currentAcademicYear) {
            $query->where('academic_year_id', $currentAcademicYear->id);
        })->sum('amount_paid');

        return number_format($revenue, 0);
    }

    /**
     * Get enrollment trend for last 6 months
     */
    private function getEnrollmentTrend()
    {
        $months = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->format('M Y');
            
            // Count students enrolled up to that month
            $count = Student::where('enrollment_date', '<=', $date->endOfMonth())
                ->where('status', 'active')
                ->count();
            
            $months[] = $monthName;
            $data[] = $count;
        }

        return [
            'labels' => $months,
            'data' => $data
        ];
    }

    /**
     * Get fees collection overview
     */
    private function getFeesCollectionOverview($currentTerm = null)
    {
        if (!$currentTerm) {
            $currentAcademicYear = AcademicYear::where('is_current', true)->first();
            if (!$currentAcademicYear) {
                return [
                    'labels' => [],
                    'collected' => [],
                    'pending' => []
                ];
            }
            
            // Get all terms for current academic year
            $terms = Term::where('academic_year_id', $currentAcademicYear->id)->get();
        } else {
            $terms = collect([$currentTerm]);
        }

        $labels = [];
        $collected = [];
        $pending = [];

        foreach ($terms as $term) {
            $labels[] = $term->term_name;
            
            // Get total fees for this term
            $totalFees = DB::table('student_fees')
                ->join('fee_structures', 'student_fees.fee_structure_id', '=', 'fee_structures.id')
                ->where('fee_structures.term_id', $term->id)
                ->sum('student_fees.amount');
            
            // Get collected fees for this term
            $collectedFees = DB::table('student_fees')
                ->join('fee_structures', 'student_fees.fee_structure_id', '=', 'fee_structures.id')
                ->where('fee_structures.term_id', $term->id)
                ->sum('student_fees.amount_paid');
            
            $collected[] = $collectedFees;
            $pending[] = $totalFees - $collectedFees;
        }

        return [
            'labels' => $labels,
            'collected' => $collected,
            'pending' => $pending,
            'total_expected' => array_sum($collected) + array_sum($pending),
            'total_collected' => array_sum($collected),
            'collection_percentage' => array_sum($collected) > 0 ? 
                round((array_sum($collected) / (array_sum($collected) + array_sum($pending))) * 100, 2) : 0
        ];
    }

    /**
     * Get user-specific dashboard data based on role
     */
    private function getUserSpecificData()
    {
        $user = auth()->user();
        $data = [];

        if ($user->hasRole('Teacher')) {
            // Teacher-specific data
            $teacher = $user->teacher;
            if ($teacher) {
                $data['my_classes'] = $teacher->classAssignments()
                    ->with(['class', 'section', 'subject'])
                    ->get();
                $data['total_students'] = Student::whereIn('class_id', 
                    $teacher->classAssignments->pluck('class_id')
                )->count();
            }
        }

        if ($user->hasRole('Student')) {
            // Student-specific data
            $student = $user->student;
            if ($student) {
                $data['my_class'] = $student->class;
                $data['my_section'] = $student->section;
                $data['pending_fees'] = $student->fees()
                    ->where('status', '!=', 'paid')
                    ->sum('balance');
                $data['attendance_percentage'] = $this->getStudentAttendancePercentage($student->id);
            }
        }

        if ($user->hasRole('Parent')) {
            // Parent-specific data (if parent model exists)
            // You can add parent-student relationships here
        }

        if ($user->hasAnyRole(['Admin', 'Super Admin', 'Principal'])) {
            // Admin-specific data
            $data['pending_payments'] = DB::table('student_fees')
                ->where('status', 'pending')
                ->orWhere('status', 'partial')
                ->count();
            
            $data['today_attendance'] = DB::table('attendance')
                ->where('date', today())
                ->count();
            
            $data['low_attendance_students'] = Student::whereHas('attendance', function($query) {
                $query->selectRaw('student_id, 
                    (COUNT(CASE WHEN status = "present" THEN 1 END) * 100.0 / COUNT(*)) as percentage')
                    ->groupBy('student_id')
                    ->havingRaw('percentage < 75');
            })->count();
        }

        if ($user->hasRole('Bursar')) {
            // Bursar-specific data
            $data['today_payments'] = Payment::whereDate('payment_date', today())->sum('amount_paid');
            $data['this_week_payments'] = Payment::whereBetween('payment_date', 
                [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]
            )->sum('amount_paid');
            $data['this_month_payments'] = Payment::whereMonth('payment_date', Carbon::now()->month)
                ->whereYear('payment_date', Carbon::now()->year)
                ->sum('amount_paid');
            $data['pending_fees_count'] = DB::table('student_fees')
                ->where('status', '!=', 'paid')
                ->count();
        }

        return $data;
    }

    /**
     * Get student attendance percentage
     */
    private function getStudentAttendancePercentage($studentId)
    {
        $totalDays = DB::table('attendance')
            ->where('student_id', $studentId)
            ->count();

        if ($totalDays == 0) {
            return 0;
        }

        $presentDays = DB::table('attendance')
            ->where('student_id', $studentId)
            ->where('status', 'present')
            ->count();

        return round(($presentDays / $totalDays) * 100, 2);
    }

    /**
     * Get quick statistics for widgets
     */
    public function getQuickStats()
    {
        $stats = [
            'students' => [
                'total' => Student::count(),
                'active' => Student::where('status', 'active')->count(),
                'inactive' => Student::where('status', 'inactive')->count(),
                'new_this_month' => Student::whereMonth('enrollment_date', Carbon::now()->month)
                    ->whereYear('enrollment_date', Carbon::now()->year)
                    ->count()
            ],
            'teachers' => [
                'total' => Teacher::count(),
                'active' => Teacher::where('status', 'active')->count(),
            ],
            'finances' => [
                'total_collected' => Payment::sum('amount_paid'),
                'today_collection' => Payment::whereDate('payment_date', today())->sum('amount_paid'),
                'pending_fees' => DB::table('student_fees')->where('status', '!=', 'paid')->sum('balance'),
            ],
            'attendance' => [
                'today_marked' => DB::table('attendance')->where('date', today())->count(),
                'today_present' => DB::table('attendance')->where('date', today())->where('status', 'present')->count(),
                'today_absent' => DB::table('attendance')->where('date', today())->where('status', 'absent')->count(),
            ]
        ];

        return response()->json($stats);
    }
}