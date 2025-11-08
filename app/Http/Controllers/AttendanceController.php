<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Section;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Display attendance management page
     */
    public function index(Request $request)
    {
        $classes = ClassModel::orderBy('level')->get();
        $sections = Section::with('class')->get();
        
        // Get selected filters
        $selectedDate = $request->get('date', today()->format('Y-m-d'));
        $selectedClass = $request->get('class_id');
        $selectedSection = $request->get('section_id');

        // If class and section are selected, get students
        $students = null;
        $attendanceRecords = [];
        
        if ($selectedClass && $selectedSection) {
            $students = Student::where('class_id', $selectedClass)
                ->where('section_id', $selectedSection)
                ->where('status', 'active')
                ->orderBy('first_name')
                ->get();

            // Get existing attendance records for this date
            $attendanceRecords = Attendance::where('date', $selectedDate)
                ->where('class_id', $selectedClass)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        }

        return view('attendance.index', compact(
            'classes',
            'sections',
            'selectedDate',
            'selectedClass',
            'selectedSection',
            'students',
            'attendanceRecords'
        ));
    }

    /**
     * Store attendance records
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late,excused',
            'attendance.*.remarks' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            foreach ($validated['attendance'] as $record) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $record['student_id'],
                        'date' => $validated['date'],
                        'class_id' => $validated['class_id'],
                    ],
                    [
                        'status' => $record['status'],
                        'remarks' => $record['remarks'] ?? null,
                        'marked_by' => auth()->id(),
                    ]
                );
            }

            DB::commit();

            return redirect()
                ->route('attendance.index', [
                    'date' => $validated['date'],
                    'class_id' => $validated['class_id'],
                    'section_id' => $validated['section_id']
                ])
                ->with('success', 'Attendance marked successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to mark attendance: ' . $e->getMessage());
        }
    }

    /**
     * View attendance reports
     */
    public function reports(Request $request)
    {
        $classes = ClassModel::orderBy('level')->get();
        $sections = Section::with('class')->get();

        // Get filters
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $classId = $request->get('class_id');
        $sectionId = $request->get('section_id');
        $studentId = $request->get('student_id');

        $reportData = null;

        if ($classId && $sectionId) {
            // Get students in selected class/section
            $students = Student::where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->where('status', 'active')
                ->when($studentId, function($query) use ($studentId) {
                    return $query->where('id', $studentId);
                })
                ->orderBy('first_name')
                ->get();

            $reportData = [];

            foreach ($students as $student) {
                $attendance = Attendance::where('student_id', $student->id)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->get();

                $totalDays = $attendance->count();
                $presentDays = $attendance->where('status', 'present')->count();
                $absentDays = $attendance->where('status', 'absent')->count();
                $lateDays = $attendance->where('status', 'late')->count();
                $excusedDays = $attendance->where('status', 'excused')->count();

                $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;

                $reportData[] = [
                    'student' => $student,
                    'total_days' => $totalDays,
                    'present' => $presentDays,
                    'absent' => $absentDays,
                    'late' => $lateDays,
                    'excused' => $excusedDays,
                    'percentage' => $percentage,
                ];
            }
        }

        return view('attendance.reports', compact(
            'classes',
            'sections',
            'startDate',
            'endDate',
            'classId',
            'sectionId',
            'studentId',
            'reportData'
        ));
    }

    /**
     * View student attendance history
     */
    public function studentHistory(Student $student)
    {
        $attendance = Attendance::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->paginate(20);

        // Calculate statistics
        $totalDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)
            ->where('status', 'present')->count();
        $absentDays = Attendance::where('student_id', $student->id)
            ->where('status', 'absent')->count();
        
        $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;

        $stats = [
            'total_days' => $totalDays,
            'present' => $presentDays,
            'absent' => $absentDays,
            'percentage' => $percentage,
        ];

        return view('attendance.student-history', compact('student', 'attendance', 'stats'));
    }

    /**
     * Daily attendance summary
     */
    public function dailySummary(Request $request)
    {
        $date = $request->get('date', today()->format('Y-m-d'));

        // Get attendance summary by class
        $summary = DB::table('attendance')
            ->join('classes', 'attendance.class_id', '=', 'classes.id')
            ->where('attendance.date', $date)
            ->select(
                'classes.id',
                'classes.class_name',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN attendance.status = "present" THEN 1 ELSE 0 END) as present'),
                DB::raw('SUM(CASE WHEN attendance.status = "absent" THEN 1 ELSE 0 END) as absent'),
                DB::raw('SUM(CASE WHEN attendance.status = "late" THEN 1 ELSE 0 END) as late'),
                DB::raw('SUM(CASE WHEN attendance.status = "excused" THEN 1 ELSE 0 END) as excused')
            )
            ->groupBy('classes.id', 'classes.class_name')
            ->orderBy('classes.class_name')
            ->get();

        // Overall statistics
        $overallStats = [
            'total_marked' => Attendance::where('date', $date)->count(),
            'total_present' => Attendance::where('date', $date)->where('status', 'present')->count(),
            'total_absent' => Attendance::where('date', $date)->where('status', 'absent')->count(),
            'total_students' => Student::where('status', 'active')->count(),
        ];

        return view('attendance.daily-summary', compact('date', 'summary', 'overallStats'));
    }

    /**
     * Export attendance report
     */
    public function export(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $classId = $request->get('class_id');
        $sectionId = $request->get('section_id');

        $query = Attendance::with(['student', 'class', 'markedBy'])
            ->whereBetween('date', [$startDate, $endDate]);

        if ($classId) {
            $query->where('class_id', $classId);
        }

        if ($sectionId) {
            $query->whereHas('student', function($q) use ($sectionId) {
                $q->where('section_id', $sectionId);
            });
        }

        $records = $query->orderBy('date', 'desc')->get();

        $filename = 'attendance_' . $startDate . '_to_' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($records) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Date',
                'Student Name',
                'Admission Number',
                'Class',
                'Status',
                'Remarks',
                'Marked By'
            ]);

            foreach ($records as $record) {
                fputcsv($file, [
                    $record->date->format('Y-m-d'),
                    $record->student->first_name . ' ' . $record->student->last_name,
                    $record->student->admission_number,
                    $record->class->class_name,
                    ucfirst($record->status),
                    $record->remarks ?? '-',
                    $record->markedBy->username ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk mark attendance (quick actions)
     */
    public function bulkMark(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'status' => 'required|in:present,absent',
        ]);

        $students = Student::where('class_id', $validated['class_id'])
            ->where('section_id', $validated['section_id'])
            ->where('status', 'active')
            ->get();

        DB::beginTransaction();

        try {
            foreach ($students as $student) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'date' => $validated['date'],
                        'class_id' => $validated['class_id'],
                    ],
                    [
                        'status' => $validated['status'],
                        'marked_by' => auth()->id(),
                    ]
                );
            }

            DB::commit();

            $message = 'All students marked as ' . $validated['status'];

            return redirect()
                ->route('attendance.index', [
                    'date' => $validated['date'],
                    'class_id' => $validated['class_id'],
                    'section_id' => $validated['section_id']
                ])
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->with('error', 'Failed to mark attendance: ' . $e->getMessage());
        }
    }

}