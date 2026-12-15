<?php

namespace App\Support;

use App\Models\Project;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Builds schema.org structured data for search engines.
 *
 * The arrays live here, not in Blade, because Blade compiles the "@context"
 * key as its own directive and breaks the page.
 */
class StructuredData
{
    public static function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'GovernmentOrganization',
            'name' => 'Sangguniang Kabataan of Barangay Poblacion',
            'alternateName' => 'SK Barangay Poblacion',
            'url' => route('landing'),
            'logo' => asset('images/logo.png'),
            'description' => 'The official youth council of Barangay Poblacion, Lake Sebu, South Cotabato. We run youth programs, events and the official SK ID.',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Barangay Hall, Brgy. Poblacion',
                'addressLocality' => 'Lake Sebu',
                'addressRegion' => 'South Cotabato',
                'addressCountry' => 'PH',
            ],
            'email' => 'sk@poblacion.gov.ph',
            'telephone' => '+63-912-345-6789',
            'areaServed' => [
                '@type' => 'AdministrativeArea',
                'name' => 'Barangay Poblacion, Lake Sebu',
            ],
        ];
    }

    /**
     * A list of events, one for each project.
     */
    public static function eventList(Collection $projects): array
    {
        $items = $projects->values()->map(function (Project $project, int $index) {
            return [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'Event',
                    'name' => $project->title,
                    'description' => Str::limit(strip_tags((string) $project->description), 200),
                    'startDate' => $project->event_date->toAtomString(),
                    'eventStatus' => 'https://schema.org/EventScheduled',
                    'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                    'image' => $project->image_path ? asset($project->image_path) : asset('images/sk.png'),
                    'url' => route('projects.all'),
                    'location' => [
                        '@type' => 'Place',
                        'name' => 'Barangay Poblacion, Lake Sebu',
                        'address' => [
                            '@type' => 'PostalAddress',
                            'addressLocality' => 'Lake Sebu',
                            'addressRegion' => 'South Cotabato',
                            'addressCountry' => 'PH',
                        ],
                    ],
                    'organizer' => [
                        '@type' => 'GovernmentOrganization',
                        'name' => 'Sangguniang Kabataan of Barangay Poblacion',
                        'url' => route('landing'),
                    ],
                ],
            ];
        })->all();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Projects and events of SK Barangay Poblacion',
            'itemListElement' => $items,
        ];
    }

    /**
     * @param  array<int, array{name: string, url: string}>  $items
     */
    public static function breadcrumbs(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function toJson(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
