<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::with('postedBy');

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        if ($request->filled('audience')) {
            $query->where('target_audience', $request->audience);
        }

        $announcements = $query->orderBy('date', 'desc')->paginate(15);

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        abort_if(!auth()->user()->can('announcements.create'), 403, 'You do not have permission to create announcements.');
        
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('announcements.create'), 403, 'You do not have permission to create announcements.');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_audience' => 'required|in:all,students,teachers,parents',
            'date' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $validated['posted_by'] = auth()->id();
        $validated['is_active'] = $request->has('is_active');

        Announcement::create($validated);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement created successfully!');
    }

    public function show(Announcement $announcement)
    {
        $announcement->load('postedBy');
        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        abort_if(!auth()->user()->can('announcements.edit'), 403, 'You do not have permission to edit announcements.');
        
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        abort_if(!auth()->user()->can('announcements.edit'), 403, 'You do not have permission to edit announcements.');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_audience' => 'required|in:all,students,teachers,parents',
            'date' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $announcement->update($validated);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        abort_if(!auth()->user()->can('announcements.delete'), 403, 'You do not have permission to delete announcements.');
        
        $announcement->delete();

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully!');
    }
}
