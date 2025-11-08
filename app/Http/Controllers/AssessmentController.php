<?php

namespace App\Http\Controllers;

use App\Models\Term;
use App\Models\Subject;
use App\Models\Assessment;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassModel::orderBy('level')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        $terms = Term::orderBy('start_date', 'desc')->get();

        $query = Assessment::with(['class', 'subject', 'term']);

        // Apply filters
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        $assessments = $query->orderBy('date', 'desc')->paginate(20);

        return view('assessments.index', compact('assessments', 'classes', 'subjects', 'terms'));
    }

    public function create()
    {
        $classes = ClassModel::orderBy('level')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        $terms = Term::orderBy('start_date', 'desc')->get();

        return view('assessments.create', compact('classes', 'subjects', 'terms'));
    }

    public function store(Request $request)
    {
        // Log the incoming request for debugging
        \Log::info('Assessment Store Request', $request->all());

        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'term_id' => 'required|exists:terms,id',
            'assessment_name' => 'required|string|max:255',
            'assessment_type' => 'required|string|max:100',
            'max_marks' => 'required|numeric|min:1',
            'date' => 'required|date',
        ]);

        try {
            $assessment = Assessment::create($validated);
            
            \Log::info('Assessment Created', ['id' => $assessment->id]);

            return redirect()
                ->route('assessments.index')
                ->with('success', 'Assessment created successfully!');

        } catch (\Exception $e) {
            \Log::error('Assessment Creation Failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Failed to create assessment: ' . $e->getMessage());
        }
    }

    public function show(Assessment $assessment)
    {
        $assessment->load(['class', 'subject', 'term', 'grades.student']);

        return view('assessments.show', compact('assessment'));
    }

    public function edit(Assessment $assessment)
    {
        $classes = ClassModel::orderBy('level')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        $terms = Term::orderBy('start_date', 'desc')->get();

        return view('assessments.edit', compact('assessment', 'classes', 'subjects', 'terms'));
    }

    public function update(Request $request, Assessment $assessment)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'term_id' => 'required|exists:terms,id',
            'assessment_name' => 'required|string|max:255',
            'assessment_type' => 'required|string|max:100',
            'max_marks' => 'required|numeric|min:1',
            'date' => 'required|date',
        ]);

        try {
            $assessment->update($validated);

            return redirect()
                ->route('assessments.index')
                ->with('success', 'Assessment updated successfully!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update assessment: ' . $e->getMessage());
        }
    }

    public function destroy(Assessment $assessment)
    {
        try {
            // Check if assessment has grades
            if ($assessment->grades()->count() > 0) {
                return back()
                    ->with('error', 'Cannot delete assessment with existing grades. Delete grades first.');
            }

            $assessment->delete();

            return redirect()
                ->route('assessments.index')
                ->with('success', 'Assessment deleted successfully!');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete assessment: ' . $e->getMessage());
        }
    }
}
