<?php

namespace App\Http\Controllers;

use App\Models\DisclosureCategory;
use App\Models\User;
use App\Models\Project; // 1. Import the Project model

class LandingPageController extends Controller
{
    public function index()
    {
        $youthCount = User::where('role', 'kabataan')->count();

        // 2. Fetch the 3 most recent projects based on event date
        $projects = Project::withCount([
                'registrations as my_registration_count' => fn ($query) => $query->where('user_id', auth()->id() ?? 0),
            ])
            ->orderBy('event_date', 'desc')
            ->take(3)
            ->get();

        $categories = DisclosureCategory::with(['documents' => function($query) {
            $query->orderBy('year', 'desc');
        }])->get();

        $disclosureData = [];
        foreach ($categories as $category) {
            $files = [];
            foreach ($category->documents as $doc) {
                $files[] = [
                    'year' => $doc->year,
                    'title' => $doc->title,
                    'desc' => 'Uploaded ' . $doc->created_at->format('M d, Y'),
                    'url' => asset($doc->file_path),
                ];
            }
            $disclosureData[$category->id] = $files;
        }

        // 3. Add $projects to the compact() array
        return view('landing.index', compact('categories', 'disclosureData', 'youthCount', 'projects'));
    }

    public function projects()
{
    // Fetch 9 projects per page (perfect for a 3-column grid)
    $projects = Project::withCount([
            'registrations as my_registration_count' => fn ($query) => $query->where('user_id', auth()->id() ?? 0),
        ])
        ->orderBy('event_date', 'desc')
        ->paginate(9);

    return view('landing.projects', compact('projects'));
    }

    /**
     * XML sitemap for search engines.
     */
    public function sitemap()
    {
        $lastProject = Project::orderBy('updated_at', 'desc')->first();
        $lastUpdate = $lastProject ? $lastProject->updated_at->toAtomString() : now()->toAtomString();

        $urls = [
            [
                'loc' => route('landing'),
                'lastmod' => $lastUpdate,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('projects.all'),
                'lastmod' => $lastUpdate,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
        ];

        // Extra pages of the project list (page 2, 3, ...).
        $perPage = 9;
        $totalPages = (int) ceil(Project::count() / $perPage);
        for ($page = 2; $page <= $totalPages; $page++) {
            $urls[] = [
                'loc' => route('projects.all', ['page' => $page]),
                'lastmod' => $lastUpdate,
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * robots.txt with the correct sitemap address.
     */
    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            '',
            '# Private pages',
            'Disallow: /admin',
            'Disallow: /dashboard',
            'Disallow: /profile',
            'Disallow: /my-events',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /verify-email',
            'Disallow: /confirm-password',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
