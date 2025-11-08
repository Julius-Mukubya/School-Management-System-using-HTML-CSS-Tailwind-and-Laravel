<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassModel::all();
        $sections = Section::all();
        
        $query = Timetable::with(['class', 'section', 'subject', 'teacher']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        $timetables = $query->orderByRaw("FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
                           ->orderBy('start_time')
                           ->get();

        // Group by day of week for better display
        $groupedTimetables = $timetables->groupBy('day_of_week');

        return view('timetable.index', compact('groupedTimetables', 'classes', 'sections'));
    }

    public function create()
    {
        $classes = ClassModel::all();
        $sections = Section::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('timetable.create', compact('classes', 'sections', 'subjects', 'teachers', 'days'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        Timetable::create($validated);

        return redirect()->route('timetable.index')
            ->with('success', 'Timetable entry created successfully!');
    }

    public function show(Timetable $timetable)
    {
        $timetable->load(['class', 'section', 'subject', 'teacher']);
        return view('timetable.show', compact('timetable'));
    }

    public function edit(Timetable $timetable)
    {
        $classes = ClassModel::all();
        $sections = Section::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('timetable.edit', compact('timetable', 'classes', 'sections', 'subjects', 'teachers', 'days'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        $timetable->update($validated);

        return redirect()->route('timetable.index')
            ->with('success', 'Timetable entry updated successfully!');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();

        return redirect()->route('timetable.index')
            ->with('success', 'Timetable entry deleted successfully!');
    }
}
