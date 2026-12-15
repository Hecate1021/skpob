<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DisclosureDocument;
use App\Models\EventRegistration;
use App\Models\Project;
use App\Models\SkIdRequest;
use App\Models\Suggestion;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Main numbers
        $totalYouths = User::where('role', 'kabataan')->count();
        $pendingIds = SkIdRequest::where('status', 'pending')->count();
        $totalDisclosures = DisclosureDocument::count();

        // Events that are not yet finished
        $activeProjects = Project::whereDate('event_date', '>=', today())->count();
        $completedProjects = Project::whereDate('event_date', '<', today())->count();

        // Event attendance totals
        $totalRegistrations = EventRegistration::count();
        $totalAttended = EventRegistration::where('status', 'attended')->count();
        $attendanceRate = $totalRegistrations > 0
            ? (int) round(($totalAttended / $totalRegistrations) * 100)
            : 0;

        // Suggestions waiting for review
        $totalSuggestions = Suggestion::count();

        // 2. Demographics from the youth accounts
        $youths = User::where('role', 'kabataan')->get(['dob', 'gender', 'address']);

        $maleCount = $youths->where('gender', 'Male')->count();
        $femaleCount = $youths->where('gender', 'Female')->count();
        $otherGenderCount = $youths->count() - $maleCount - $femaleCount;

        // Age groups (SK youth age range and older)
        $ageGroups = [
            '15-17' => 0,
            '18-20' => 0,
            '21-24' => 0,
            '25-30' => 0,
            '31 and above' => 0,
            'Not set' => 0,
        ];

        foreach ($youths as $youth) {
            if (! $youth->dob) {
                $ageGroups['Not set']++;
                continue;
            }

            $age = Carbon::parse($youth->dob)->age;

            if ($age <= 17) {
                $ageGroups['15-17']++;
            } elseif ($age <= 20) {
                $ageGroups['18-20']++;
            } elseif ($age <= 24) {
                $ageGroups['21-24']++;
            } elseif ($age <= 30) {
                $ageGroups['25-30']++;
            } else {
                $ageGroups['31 and above']++;
            }
        }

        // Sitio / Purok counts taken from the address field
        $suffix = 'Poblacion Lake Sebu South Cotabato';
        $purokCounts = [];

        foreach ($youths as $youth) {
            $sitio = trim(str_ireplace($suffix, '', (string) $youth->address));
            $sitio = $sitio !== '' ? $sitio : 'Not specified';
            $purokCounts[$sitio] = ($purokCounts[$sitio] ?? 0) + 1;
        }

        arsort($purokCounts);
        $topPurok = array_key_first($purokCounts);

        // SK ID application status
        $idStatusCounts = [
            'pending' => SkIdRequest::where('status', 'pending')->count(),
            'approved' => SkIdRequest::where('status', 'approved')->count(),
            'printed' => SkIdRequest::where('status', 'printed')->count(),
            'rejected' => SkIdRequest::where('status', 'rejected')->count(),
        ];

        // 3. Recent ID requests
        $recentRequests = SkIdRequest::latest()->take(5)->get();

        // 4. Next events with their registration counts
        $upcomingEvents = Project::withCount([
                'registrations',
                'registrations as attended_count' => fn ($query) => $query->where('status', 'attended'),
            ])
            ->whereDate('event_date', '>=', today())
            ->orderBy('event_date')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'totalYouths',
            'pendingIds',
            'totalDisclosures',
            'activeProjects',
            'completedProjects',
            'totalRegistrations',
            'totalAttended',
            'attendanceRate',
            'totalSuggestions',
            'maleCount',
            'femaleCount',
            'otherGenderCount',
            'ageGroups',
            'purokCounts',
            'topPurok',
            'idStatusCounts',
            'recentRequests',
            'upcomingEvents'
        ));
    }
}
