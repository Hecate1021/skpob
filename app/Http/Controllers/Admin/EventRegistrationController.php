<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventRegistration;
use App\Models\Project;
use App\Models\SkIdRequest;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    // Monitor the registered youths of one event
    public function index(Request $request, Project $project)
    {
        $query = $project->registrations()->with(['user.latestSkIdRequest'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%");
            });
        }

        $registrations = $query->paginate(20)->withQueryString();

        $total = $project->registrations()->count();
        $attended = $project->registrations()->where('status', 'attended')->count();

        return view('admin.events.registrations', compact('project', 'registrations', 'total', 'attended'));
    }

    // Printable attendance report of one event
    public function report(Project $project)
    {
        $registrations = $project->registrations()
            ->with(['user.latestSkIdRequest'])
            ->orderBy('status')
            ->get()
            ->sortBy(fn ($r) => $r->user?->name ?? '')
            ->values();

        $total = $registrations->count();
        $attended = $registrations->where('status', 'attended')->count();

        return view('admin.events.attendance-report', compact('project', 'registrations', 'total', 'attended'));
    }

    // Scan the QR code of the ID and record the attendance
    public function mark(Request $request, Project $project)
    {
        $request->validate([
            'code' => 'required|string|max:100',
        ]);

        $skId = SkIdRequest::findByQrPayload($request->input('code'));

        if (! $skId) {
            return back()->with('error', 'This QR code is not a valid SK ID number.');
        }

        $registration = $project->registrations()->where('user_id', $skId->user_id)->first();

        if (! $registration) {
            return back()->with('error', $skId->first_name . ' ' . $skId->last_name . ' is not registered for this event.');
        }

        if ($registration->status === 'attended') {
            return back()->with('error', $skId->first_name . ' ' . $skId->last_name . ' already checked in at ' . $registration->attended_at->format('h:i A') . '.');
        }

        $registration->update([
            'status' => 'attended',
            'attended_at' => now(),
        ]);

        return back()->with('success', $skId->first_name . ' ' . $skId->last_name . ' checked in successfully.');
    }

    // Manual check in or undo, for a youth without a scannable ID
    public function update(Project $project, EventRegistration $registration)
    {
        abort_unless($registration->project_id === $project->id, 404);

        if ($registration->status === 'attended') {
            $registration->update(['status' => 'registered', 'attended_at' => null]);

            return back()->with('success', 'Attendance removed for this youth.');
        }

        $registration->update(['status' => 'attended', 'attended_at' => now()]);

        return back()->with('success', 'Attendance recorded for this youth.');
    }
}
