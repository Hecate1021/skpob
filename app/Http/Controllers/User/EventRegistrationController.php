<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\EventRegistration;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventRegistrationController extends Controller
{
    // The youth's own list of joined events
    public function index()
    {
        $registrations = EventRegistration::with('project')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $joinedIds = $registrations->where('status', '!=', 'cancelled')->pluck('project_id');

        // Events that are still accepting sign ups and not yet joined
        // (a finished event has a past event date, so it drops out here)
        $openEvents = Project::whereNotIn('id', $joinedIds)
            ->where(function ($query) {
                $query->whereNull('event_date')
                    ->orWhereDate('event_date', '>=', today()->toDateString());
            })
            ->orderBy('event_date')
            ->get()
            ->filter(fn (Project $project) => $project->isRegistrationOpen())
            ->take(6);

        return view('events.index', compact('registrations', 'openEvents'));
    }

    // Join an event (login is required by the route middleware)
    public function store(Request $request, Project $project)
    {
        if (! $project->isRegistrationOpen()) {
            return back()->with('error', 'Registration for "' . $project->title . '" is closed.');
        }

        $existing = EventRegistration::where('project_id', $project->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'You are already registered for "' . $project->title . '".');
        }

        EventRegistration::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'status' => 'registered',
        ]);

        return back()->with('success', 'You are now registered for "' . $project->title . '". See it in My Events.');
    }
}
