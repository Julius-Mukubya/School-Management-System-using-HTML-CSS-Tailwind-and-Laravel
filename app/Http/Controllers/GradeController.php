<?php

namespace App\Http\Controllers;

use App\Models\Term;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Assessment;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassModel::orderBy('level')->get();
        $sections = Section::with('class')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        $terms = Term::orderBy('start_date', 'desc')->get();

        $query = Grade::with(['student.class', 'student.section', 'assessment.subject']);

        // Apply filters
        if ($request->filled('class_id')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        if ($request->filled('section_id')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('section_id', $request->section_id);
            });
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('assessment', function($q) use ($request) {
                $q->where('subject_id', $request->subject_id);
            });
        }

        if ($request->filled('term_id')) {
            $query->whereHas('assessment', function($q) use ($request) {
                $q->where('term_id', $request->term_id);
            });
        }

        $grades = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('grades.index', compact('grades', 'classes', 'sections', 'subjects', 'terms'));
    }

    public function create(Request $request)
    {
        $classes = ClassModel::orderBy('level')->get();
        $sections = Section::with('class')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        
        // Filter assessments based on selected class and subject
        $assessmentsQuery = Assessment::with('subject', 'class');
        
        if ($request->filled('class_id')) {
            $assessmentsQuery->where('class_id', $request->class_id);
        }
        
        if ($request->filled('subject_id')) {
            $assessmentsQuery->where('subject_id', $request->subject_id);
        }
        
        $assessments = $assessmentsQuery->orderBy('date', 'desc')->get();

        $students = null;
        $assessment = null;
        $existingGrades = collect();

        // If assessment is selected, load students
        if ($request->filled('assessment_id')) {
            $assessment = Assessment::with('subject')->findOrFail($request->assessment_id);
            
            $studentsQuery = Student::where('class_id', $request->class_id)
                ->where('status', 'active');

            if ($request->filled('section_id')) {
                $studentsQuery->where('section_id', $request->section_id);
            }

            $students = $studentsQuery->orderBy('first_name')->get();

            // Get existing grades for this assessment
            $existingGrades = Grade::where('assessment_id', $assessment->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        }

        return view('grades.create', compact(
            'classes',
            'sections',
            'subjects',
            'assessments',
            'students',
            'assessment',
            'existingGrades'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'assessment_id' => 'required|exists:assessments,id',
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.marks_obtained' => 'nullable|numeric|min:0',
            'grades.*.grade' => 'nullable|string|max:5',
            'grades.*.remarks' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $assessment = Assessment::findOrFail($validated['assessment_id']);

            foreach ($validated['grades'] as $gradeData) {
                // Skip if no marks entered
                if (empty($gradeData['marks_obtained']) && $gradeData['marks_obtained'] !== '0') {
                    continue;
                }

                // Validate marks don't exceed max
                if ($gradeData['marks_obtained'] > $assessment->max_marks) {
                    throw new \Exception("Marks cannot exceed maximum marks ({$assessment->max_marks})");
                }

                Grade::updateOrCreate(
                    [
                        'student_id' => $gradeData['student_id'],
                        'assessment_id' => $validated['assessment_id'],
                    ],
                    [
                        'marks_obtained' => $gradeData['marks_obtained'],
                        'grade' => $gradeData['grade'] ?? null,
                        'remarks' => $gradeData['remarks'] ?? null,
                    ]
                );
            }

            DB::commit();

            return redirect()
                ->route('grades.index')
                ->with('success', 'Grades saved successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to save grades: ' . $e->getMessage());
        }
    }

    public function show(Grade $grade)
    {
        $grade->load(['student', 'assessment.subject', 'assessment.class', 'assessment.term']);

        return view('grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        $grade->load(['student', 'assessment.subject']);
        $assessment = $grade->assessment;

        return view('grades.edit', compact('grade', 'assessment'));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'marks_obtained' => 'required|numeric|min:0|max:' . $grade->assessment->max_marks,
            'grade' => 'nullable|string|max:5',
            'remarks' => 'nullable|string|max:255',
        ]);

        try {
            $grade->update($validated);

            return redirect()
                ->route('grades.index')
                ->with('success', 'Grade updated successfully!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update grade: ' . $e->getMessage());
        }
    }

    public function destroy(Grade $grade)
    {
        try {
            $grade->delete();

            return redirect()
                ->route('grades.index')
                ->with('success', 'Grade deleted successfully!');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete grade: ' . $e->getMessage());
        }
    }

    public function reports(Request $request)
    {
        $classes = ClassModel::orderBy('level')->get();
        $sections = Section::with('class')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        $terms = Term::orderBy('start_date', 'desc')->get();

        $reportData = null;
        $stats = null;
        $classId = $request->get('class_id');
        $sectionId = $request->get('section_id');
        $termId = $request->get('term_id');

        if ($classId && $termId) {
            $studentsQuery = Student::where('class_id', $classId)
                ->where('status', 'active');

            if ($sectionId) {
                $studentsQuery->where('section_id', $sectionId);
            }

            $students = $studentsQuery->orderBy('first_name')->get();
            $reportData = [];
            $gradeDistribution = ['A+' => 0, 'A' => 0, 'B+' => 0, 'B' => 0, 'C+' => 0, 'C' => 0, 'D' => 0, 'F' => 0];
            $totalPercentages = 0;
            $passCount = 0;
            $failCount = 0;

            foreach ($students as $student) {
                $grades = Grade::whereHas('assessment', function($q) use ($termId) {
                    $q->where('term_id', $termId);
                })
                ->where('student_id', $student->id)
                ->with('assessment.subject')
                ->get();

                if ($grades->count() == 0) continue;

                $totalMarks = 0;
                $obtainedMarks = 0;

                foreach ($grades as $grade) {
                    $totalMarks += $grade->assessment->max_marks;
                    $obtainedMarks += $grade->marks_obtained;
                }

                $percentage = $totalMarks > 0 ? round(($obtainedMarks / $totalMarks) * 100, 2) : 0;
                $totalPercentages += $percentage;
                
                // Calculate average grade for this student
                $avgGrade = '';
                if ($percentage >= 90) $avgGrade = 'A+';
                elseif ($percentage >= 80) $avgGrade = 'A';
                elseif ($percentage >= 70) $avgGrade = 'B+';
                elseif ($percentage >= 60) $avgGrade = 'B';
                elseif ($percentage >= 50) $avgGrade = 'C+';
                elseif ($percentage >= 40) $avgGrade = 'C';
                elseif ($percentage >= 30) $avgGrade = 'D';
                else $avgGrade = 'F';

                // Count this student's average grade in distribution
                if ($avgGrade && isset($gradeDistribution[$avgGrade])) {
                    $gradeDistribution[$avgGrade]++;
                }

                if ($percentage >= 40) {
                    $passCount++;
                } else {
                    $failCount++;
                }

                $reportData[] = [
                    'student' => $student,
                    'total_assessments' => $grades->count(),
                    'total_marks' => $totalMarks,
                    'obtained_marks' => $obtainedMarks,
                    'average_percentage' => $percentage,
                    'average_grade' => $avgGrade,
                ];
            }

            $totalStudents = count($reportData);
            $stats = [
                'total_students' => $totalStudents,
                'average_score' => $totalStudents > 0 ? round($totalPercentages / $totalStudents, 2) : 0,
                'pass_rate' => $totalStudents > 0 ? round(($passCount / $totalStudents) * 100, 2) : 0,
                'fail_rate' => $totalStudents > 0 ? round(($failCount / $totalStudents) * 100, 2) : 0,
                'grade_distribution' => $gradeDistribution,
            ];
        }

        return view('grades.reports', compact(
            'classes',
            'sections',
            'subjects',
            'terms',
            'classId',
            'sectionId',
            'termId',
            'reportData',
            'stats'
        ));
    }

    public function studentReport(Student $student, Request $request)
    {
        $terms = Term::orderBy('start_date', 'desc')->get();
        $termId = $request->get('term_id', $terms->first()->id ?? null);

        $grades = Grade::where('student_id', $student->id)
            ->whereHas('assessment', function($q) use ($termId) {
                if ($termId) {
                    $q->where('term_id', $termId);
                }
            })
            ->with(['assessment.subject', 'assessment.term'])
            ->get();

        $totalMarks = 0;
        $obtainedMarks = 0;

        foreach ($grades as $grade) {
            $totalMarks += $grade->assessment->max_marks;
            $obtainedMarks += $grade->marks_obtained;
        }

        $percentage = $totalMarks > 0 ? round(($obtainedMarks / $totalMarks) * 100, 2) : 0;

        return view('grades.student-report', compact(
            'student',
            'grades',
            'terms',
            'termId',
            'totalMarks',
            'obtainedMarks',
            'percentage'
        ));
    }
}
