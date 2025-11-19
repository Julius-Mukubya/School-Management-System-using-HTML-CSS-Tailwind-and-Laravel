<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        abort_if(!auth()->user()->can('sections.view'), 403, 'You do not have permission to view streams.');
        
        $sections = Section::with('class')->orderBy('class_id')->orderBy('section_name')->get();
        $classes = ClassModel::orderBy('level')->get();
        
        return view('sections.index', compact('sections', 'classes'));
    }

    public function create()
    {
        abort_if(!auth()->user()->can('sections.create'), 403, 'You do not have permission to create streams.');
        
        $classes = ClassModel::orderBy('level')->get();
        return view('sections.create', compact('classes'));
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('sections.create'), 403, 'You do not have permission to create streams.');
        
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_name' => 'required|string|max:50',
            'capacity' => 'nullable|integer|min:1',
            'room_number' => 'nullable|string|max:50',
        ]);

        // Check if section already exists for this class
        $exists = Section::where('class_id', $validated['class_id'])
            ->where('section_name', $validated['section_name'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['section_name' => 'This stream already exists for the selected class.'])->withInput();
        }

        Section::create($validated);

        return redirect()->route('sections.index')->with('success', 'Stream created successfully!');
    }

    public function edit(Section $section)
    {
        abort_if(!auth()->user()->can('sections.edit'), 403, 'You do not have permission to edit streams.');
        
        $classes = ClassModel::orderBy('level')->get();
        return view('sections.edit', compact('section', 'classes'));
    }

    public function update(Request $request, Section $section)
    {
        abort_if(!auth()->user()->can('sections.edit'), 403, 'You do not have permission to edit streams.');
        
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_name' => 'required|string|max:50',
            'capacity' => 'nullable|integer|min:1',
            'room_number' => 'nullable|string|max:50',
        ]);

        // Check if section already exists for this class (excluding current section)
        $exists = Section::where('class_id', $validated['class_id'])
            ->where('section_name', $validated['section_name'])
            ->where('id', '!=', $section->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['section_name' => 'This stream already exists for the selected class.'])->withInput();
        }

        $section->update($validated);

        return redirect()->route('sections.index')->with('success', 'Stream updated successfully!');
    }

    public function destroy(Section $section)
    {
        abort_if(!auth()->user()->can('sections.delete'), 403, 'You do not have permission to delete streams.');
        
        // Check if section has students
        if ($section->students()->count() > 0) {
            return back()->with('error', 'Cannot delete stream with assigned students. Please reassign students first.');
        }

        $section->delete();

        return redirect()->route('sections.index')->with('success', 'Stream deleted successfully!');
    }

    public function bulkCreate(Request $request)
    {
        abort_if(!auth()->user()->can('sections.create'), 403, 'You do not have permission to create streams.');
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'streams' => 'required|array|min:1',
            'streams.*' => 'required|string|max:50',
        ]);

        $created = 0;
        $skipped = 0;

        foreach ($validated['streams'] as $streamName) {
            $exists = Section::where('class_id', $validated['class_id'])
                ->where('section_name', $streamName)
                ->exists();

            if (!$exists) {
                Section::create([
                    'class_id' => $validated['class_id'],
                    'section_name' => $streamName,
                ]);
                $created++;
            } else {
                $skipped++;
            }
        }

        $message = "Created $created stream(s).";
        if ($skipped > 0) {
            $message .= " Skipped $skipped duplicate(s).";
        }

        return redirect()->route('sections.index')->with('success', $message);
    }
}
