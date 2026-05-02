<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::orderBy('created_at', 'desc')->paginate(10);
        return view('backend.events.index', compact('events'));
    }


    public function create()
    {
        return view('backend.events.create');
    }

    public function store(Request $request)
    {
        $event = new Event();
        $event->title = $request->title;
        $event->slug = Str::slug($request->title) . '-' . time();
        $event->description = $request->description;
        $event->short_description = $request->short_description;
        $event->start_date = $request->start_date;
        $event->end_date = $request->end_date;
        $event->location = $request->location;
        $event->event_type = $request->event_type;
        $event->is_active = $request->has('is_active') ? 1 : 0;
        $event->featured = $request->has('featured') ? 1 : 0;

        // Image upload
       if (!empty($request->image)) {
             $image = $request->image;

            $imageName = 'event-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/events'), $imageName);
            $event->image = $imageName;
        }

        $event->save();

        return redirect()->route('events.index')->with('success', 'Event created successfully');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('backend.events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $event->title = $request->title;
        $event->description = $request->description;
        $event->short_description = $request->short_description;
        $event->start_date = $request->start_date;
        $event->end_date = $request->end_date;
        $event->location = $request->location;
        $event->event_type = $request->event_type;
        $event->is_active = $request->has('is_active') ? 1 : 0;
        $event->featured = $request->has('featured') ? 1 : 0;

        // Image upload (update)
      if (!empty($request->image)) {
            // Delete old image
            if ($event->image && file_exists(public_path('uploads/events/' . $event->image))) {
                unlink(public_path('public/uploads/events/' . $event->image));
            }
            
            $image = $request->file('image');
            $imageName = 'event-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/events'), $imageName);
            $event->image = $imageName;
        }

        $event->save();

        return redirect()->route('events.index')->with('success', 'Event updated successfully');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        if ($event->image && file_exists(public_path('uploads/events/' . $event->image))) {
            unlink(public_path('/uploads/events/' . $event->image));
        }
        
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully');
    }

    public function updateStatus(Request $request)
    {
        $event = Event::findOrFail($request->id);
        $event->is_active = $request->status;
        $event->save();
        
        return response()->json(['success' => true]);
    }
    
    public function index_frontend(Request $request)
    {
        $events = Event::active()
            ->orderBy('featured', 'desc')
            ->orderBy('start_date', 'asc')
            ->paginate(12);
            
        $featured_events = Event::active()
            ->featured()
            ->upcoming()
            ->limit(3)
            ->get();
            
        return view('frontend.events.index', compact('events', 'featured_events'));
    }


    public function show_frontend($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        
        // Related events
        $related_events = Event::active()
            ->where('id', '!=', $event->id)
            ->where('event_type', $event->event_type)
            ->limit(4)
            ->get();
            
        return view('frontend.events.show', compact('event', 'related_events'));
    }


    public function upcoming()
    {
        $events = Event::active()
            ->upcoming()
            ->orderBy('start_date', 'asc')
            ->paginate(12);
            
        return view('frontend.events.upcoming', compact('events'));
    }


    public function ongoing()
    {
        $events = Event::active()
            ->ongoing()
            ->orderBy('end_date', 'asc')
            ->paginate(12);
            
        return view('frontend.events.ongoing', compact('events'));
    }
}
