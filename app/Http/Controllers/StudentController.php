<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use App\Models\ClassModel;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of students
     */
    public function index(Request $request)
    {
        $query = Student::with(['class', 'section', 'user']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%")
                  ->orWhere('parent_contact', 'like', "%{$search}%");
            });
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        // Filter by section
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $students = $query->paginate(15)->withQueryString();
        $classes = ClassModel::all();
        $sections = Section::all();

        return view('students.index', compact('students', 'classes', 'sections'));
    }

    /**
     * Show the form for creating a new student
     */
    public function create()
    {
        $classes = ClassModel::orderBy('level')->get();
        $sections = Section::all();
        
        return view('students.create', compact('classes', 'sections'));
    }

    /**
     * Store a newly created student
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'admission_number' => 'required|unique:students,admission_number',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'parent_contact' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            
            // Optional user account fields
            'create_account' => 'boolean',
            'email' => 'nullable|email|unique:users,email',
            'username' => 'nullable|string|unique:users,username',
            'password' => 'nullable|min:8|confirmed',
        ]);

        DB::beginTransaction();
        
        try {
            $userId = null;
            
            // Create user account if requested
            if ($request->has('create_account') && $request->create_account) {
                $user = User::create([
                    'username' => $validated['username'] ?? strtolower($validated['first_name'] . '.' . $validated['last_name']),
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password'] ?? 'password123'),
                    'status' => 'active'
                ]);

                // Assign student role
                $studentRole = Role::where('role_name', 'Student')->first();
                if ($studentRole) {
                    $user->roles()->attach($studentRole);
                }

                $userId = $user->id;
            }

            // Create student
            $student = Student::create([
                'user_id' => $userId,
                'admission_number' => $validated['admission_number'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'parent_contact' => $validated['parent_contact'],
                'enrollment_date' => now(),
                'class_id' => $validated['class_id'],
                'section_id' => $validated['section_id'],
                'status' => 'active'
            ]);

            DB::commit();

            return redirect()
                ->route('students.show', $student)
                ->with('success', 'Student created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Failed to create student: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified student
     */
    public function show(Student $student)
    {
        $student->load([
            'class', 
            'section', 
            'user.roles',
            'parents', 
            'attendance' => function($query) {
                $query->orderBy('date', 'desc')->limit(10);
            },
            'grades.assessment.subject',
            'fees.feeStructure'
        ]);

        // Calculate statistics
        $totalFees = $student->fees()->sum('amount');
        $paidFees = $student->fees()->sum('amount_paid');
        
        $stats = [
            'total_attendance' => $student->attendance()->count(),
            'present_days' => $student->attendance()->where('status', 'present')->count(),
            'absent_days' => $student->attendance()->where('status', 'absent')->count(),
            'total_fees' => $totalFees,
            'paid_fees' => $paidFees,
            'pending_fees' => $totalFees - $paidFees,
        ];

        // Attendance percentage
        if ($stats['total_attendance'] > 0) {
            $stats['attendance_percentage'] = round(($stats['present_days'] / $stats['total_attendance']) * 100, 2);
        } else {
            $stats['attendance_percentage'] = 0;
        }

        return view('students.show', compact('student', 'stats'));
    }

    /**
     * Show the form for editing the specified student
     */
    public function edit(Student $student)
    {
        $classes = ClassModel::orderBy('level')->get();
        $sections = Section::all();
        
        return view('students.edit', compact('student', 'classes', 'sections'));
    }

    /**
     * Update the specified student
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'admission_number' => [
                'required',
                Rule::unique('students', 'admission_number')->ignore($student->id)
            ],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'parent_contact' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive,graduated,transferred',
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student
     */
    public function destroy(Student $student)
    {
        try {
            $student->delete();

            return redirect()
                ->route('students.index')
                ->with('success', 'Student deleted successfully!');
                
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete student: ' . $e->getMessage());
        }
    }

    /**
     * Get sections by class (AJAX)
     */
    public function getSectionsByClass($classId)
    {
        $sections = Section::where('class_id', $classId)->get();
        return response()->json($sections);
    }

    /**
     * Export students to CSV
     */
    public function export(Request $request)
    {
        $query = Student::with(['class', 'section']);

        // Apply same filters as index
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->get();

        $filename = 'students_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($students) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Admission Number',
                'First Name',
                'Last Name',
                'Date of Birth',
                'Gender',
                'Class',
                'Section',
                'Parent Contact',
                'Status',
                'Enrollment Date'
            ]);

            // Data rows
            foreach ($students as $student) {
                fputcsv($file, [
                    $student->admission_number,
                    $student->first_name,
                    $student->last_name,
                    $student->date_of_birth->format('Y-m-d'),
                    ucfirst($student->gender),
                    $student->class->class_name ?? 'N/A',
                    $student->section->section_name ?? 'N/A',
                    $student->parent_contact,
                    ucfirst($student->status),
                    $student->enrollment_date->format('Y-m-d')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk actions (activate, deactivate, delete)
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id'
        ]);

        $count = 0;

        switch ($request->action) {
            case 'activate':
                $count = Student::whereIn('id', $request->student_ids)
                    ->update(['status' => 'active']);
                $message = "$count student(s) activated successfully!";
                break;

            case 'deactivate':
                $count = Student::whereIn('id', $request->student_ids)
                    ->update(['status' => 'inactive']);
                $message = "$count student(s) deactivated successfully!";
                break;

            case 'delete':
                $count = Student::whereIn('id', $request->student_ids)->delete();
                $message = "$count student(s) deleted successfully!";
                break;
        }

        return redirect()
            ->route('students.index')
            ->with('success', $message);
    }

    /**
     * Print student ID card
     */
    public function printIdCard(Student $student)
    {
        $student->load(['class', 'section']);
        return view('students.id-card', compact('student'));
    }
}