<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('createdBy');

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        $events = $query->orderBy('date', 'desc')->paginate(12);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        abort_if(!auth()->user()->can('events.create'), 403, 'You do not have permission to create events.');
        
        return view('events.create');
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('events.create'), 403, 'You do not have permission to create events.');
        
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        $validated['created_by'] = auth()->id();

        Event::create($validated);

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully!');
    }

    public function show(Event $event)
    {
        $event->load('createdBy');
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        abort_if(!auth()->user()->can('events.edit'), 403, 'You do not have permission to edit events.');
        
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        abort_if(!auth()->user()->can('events.edit'), 403, 'You do not have permission to edit events.');
        
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event)
    {
        abort_if(!auth()->user()->can('events.delete'), 403, 'You do not have permission to delete events.');
        
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }
}
