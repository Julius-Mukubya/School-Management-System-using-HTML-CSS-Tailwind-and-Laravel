<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use App\Models\Role;
use App\Models\Subject;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    /**
     * Display a listing of teachers
     */
    public function index(Request $request)
    {
        $query = Teacher::with(['user.roles', 'classAssignments.class', 'classAssignments.subject']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by specialization
        if ($request->filled('specialization')) {
            $query->where('specialization', 'like', "%{$request->specialization}%");
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $teachers = $query->paginate(15)->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new teacher
     */
    public function create()
    {
        $subjects = Subject::orderBy('subject_name')->get();
        
        return view('teachers.create', compact('subjects'));
    }

    /**
     * Store a newly created teacher
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|unique:teachers,employee_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'qualification' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'hire_date' => 'required|date',
            'phone' => 'required|string|max:255',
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

                // Assign teacher role
                $teacherRole = Role::where('role_name', 'Teacher')->first();
                if ($teacherRole) {
                    $user->roles()->attach($teacherRole);
                }

                $userId = $user->id;
            }

            // Create teacher
            $teacher = Teacher::create([
                'user_id' => $userId,
                'employee_id' => $validated['employee_id'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'qualification' => $validated['qualification'],
                'specialization' => $validated['specialization'],
                'hire_date' => $validated['hire_date'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'status' => 'active'
            ]);

            DB::commit();

            return redirect()
                ->route('teachers.show', $teacher)
                ->with('success', 'Teacher created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Failed to create teacher: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified teacher
     */
    public function show(Teacher $teacher)
    {
        $teacher->load([
            'user.roles',
            'classAssignments' => function($query) {
                $query->with(['class', 'section', 'subject', 'academicYear', 'term'])
                      ->latest();
            }
        ]);

        // Get classes taught by this teacher (unique)
        $classesTaught = $teacher->classAssignments
            ->unique(function($assignment) {
                return $assignment->class_id . '-' . $assignment->section_id;
            })
            ->count();

        // Get subjects taught
        $subjectsTaught = $teacher->classAssignments
            ->pluck('subject_id')
            ->unique()
            ->count();

        // Calculate total students (approximate - students in assigned classes)
        $totalStudents = DB::table('students')
            ->whereIn('class_id', $teacher->classAssignments->pluck('class_id'))
            ->where('status', 'active')
            ->count();

        $stats = [
            'classes_taught' => $classesTaught,
            'subjects_taught' => $subjectsTaught,
            'total_students' => $totalStudents,
            'years_of_service' => now()->diffInYears($teacher->hire_date),
        ];

        return view('teachers.show', compact('teacher', 'stats'));
    }

    /**
     * Show the form for editing the specified teacher
     */
    public function edit(Teacher $teacher)
    {
        $subjects = Subject::orderBy('subject_name')->get();
        
        return view('teachers.edit', compact('teacher', 'subjects'));
    }

    /**
     * Update the specified teacher
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                Rule::unique('teachers', 'employee_id')->ignore($teacher->id)
            ],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'qualification' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'hire_date' => 'required|date',
            'phone' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive,retired',
        ]);

        $teacher->update($validated);

        return redirect()
            ->route('teachers.show', $teacher)
            ->with('success', 'Teacher updated successfully!');
    }

    /**
     * Remove the specified teacher
     */
    public function destroy(Teacher $teacher)
    {
        try {
            // Check if teacher has class assignments
            if ($teacher->classAssignments()->exists()) {
                return back()
                    ->with('error', 'Cannot delete teacher with active class assignments. Please remove assignments first.');
            }

            $teacher->delete();

            return redirect()
                ->route('teachers.index')
                ->with('success', 'Teacher deleted successfully!');
                
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete teacher: ' . $e->getMessage());
        }
    }

    /**
     * Assign subjects and classes to teacher
     */
    public function assignClasses(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'assignments' => 'required|array',
            'assignments.*.class_id' => 'required|exists:classes,id',
            'assignments.*.section_id' => 'required|exists:sections,id',
            'assignments.*.subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'term_id' => 'required|exists:terms,id',
        ]);

        DB::beginTransaction();
        
        try {
            foreach ($validated['assignments'] as $assignment) {
                $teacher->classAssignments()->create([
                    'class_id' => $assignment['class_id'],
                    'section_id' => $assignment['section_id'],
                    'subject_id' => $assignment['subject_id'],
                    'academic_year_id' => $validated['academic_year_id'],
                    'term_id' => $validated['term_id'],
                ]);
            }

            DB::commit();

            return redirect()
                ->route('teachers.show', $teacher)
                ->with('success', 'Class assignments added successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->with('error', 'Failed to assign classes: ' . $e->getMessage());
        }
    }

    /**
     * Export teachers to CSV
     */
    public function export(Request $request)
    {
        $query = Teacher::with(['user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $teachers = $query->get();

        $filename = 'teachers_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($teachers) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'Employee ID',
                'First Name',
                'Last Name',
                'Date of Birth',
                'Qualification',
                'Specialization',
                'Phone',
                'Hire Date',
                'Status'
            ]);

            foreach ($teachers as $teacher) {
                fputcsv($file, [
                    $teacher->employee_id,
                    $teacher->first_name,
                    $teacher->last_name,
                    $teacher->date_of_birth->format('Y-m-d'),
                    $teacher->qualification,
                    $teacher->specialization,
                    $teacher->phone,
                    $teacher->hire_date->format('Y-m-d'),
                    ucfirst($teacher->status)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'teacher_ids' => 'required|array',
            'teacher_ids.*' => 'exists:teachers,id'
        ]);

        $count = 0;

        switch ($request->action) {
            case 'activate':
                $count = Teacher::whereIn('id', $request->teacher_ids)
                    ->update(['status' => 'active']);
                $message = "$count teacher(s) activated successfully!";
                break;

            case 'deactivate':
                $count = Teacher::whereIn('id', $request->teacher_ids)
                    ->update(['status' => 'inactive']);
                $message = "$count teacher(s) deactivated successfully!";
                break;

            case 'delete':
                $count = Teacher::whereIn('id', $request->teacher_ids)->delete();
                $message = "$count teacher(s) deleted successfully!";
                break;
        }

        return redirect()
            ->route('teachers.index')
            ->with('success', $message);
    }
}