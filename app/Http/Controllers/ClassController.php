<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::withCount(['students', 'sections'])->get();
        
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        abort_if(!auth()->user()->can('classes.create'), 403, 'You do not have permission to create classes.');
        
        return view('classes.create');
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('classes.create'), 403, 'You do not have permission to create classes.');
        
        $validated = $request->validate([
            'class_name' => 'required|string|max:100|unique:classes,class_name',
            'class_numeric' => 'required|integer|min:1|max:20',
            'description' => 'nullable|string',
        ]);

        ClassModel::create($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Class created successfully!');
    }

    public function show(ClassModel $class)
    {
        $class->load(['sections', 'students']);
        $studentCount = $class->students()->count();
        $sectionCount = $class->sections()->count();
        
        return view('classes.show', compact('class', 'studentCount', 'sectionCount'));
    }

    public function edit(ClassModel $class)
    {
        abort_if(!auth()->user()->can('classes.edit'), 403, 'You do not have permission to edit classes.');
        
        return view('classes.edit', compact('class'));
    }

    public function update(Request $request, ClassModel $class)
    {
        abort_if(!auth()->user()->can('classes.edit'), 403, 'You do not have permission to edit classes.');
        
        $validated = $request->validate([
            'class_name' => 'required|string|max:100|unique:classes,class_name,' . $class->id,
            'class_numeric' => 'required|integer|min:1|max:20',
            'description' => 'nullable|string',
        ]);

        $class->update($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully!');
    }

    public function destroy(ClassModel $class)
    {
        abort_if(!auth()->user()->can('classes.delete'), 403, 'You do not have permission to delete classes.');
        
        // Check if class has students
        if ($class->students()->count() > 0) {
            return redirect()->route('classes.index')
                ->with('error', 'Cannot delete class with enrolled students!');
        }

        $class->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully!');
    }
}
