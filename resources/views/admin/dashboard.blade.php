@extends('layouts.admin')

@section('header_title', 'Admin Dashboard')

@section('content')
    <!-- Welcome Banner (hides after 5 seconds) -->
    <div id="welcome-banner" class="bg-gradient-to-r from-sk-darkgreen to-sk-green rounded-2xl shadow-sm p-5 sm:p-6 lg:p-8 mb-6 sm:mb-8 flex items-center justify-between gap-4 transition-all duration-500 ease-out">
        <div class="min-w-0">
            <p class="text-xs font-bold uppercase tracking-widest text-sk-yellow mb-1">{{ now()->format('l, F d, Y') }}</p>
            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white mb-1 leading-tight">Welcome back, {{ Auth::user()->name }}!</h3>
            <p class="text-sm sm:text-base text-green-50">Here is what is happening in Barangay Poblacion today.</p>
        </div>
        <div class="hidden md:flex w-16 h-16 lg:w-20 lg:h-20 rounded-2xl bg-white/10 items-center justify-center shrink-0">
            <i class="fas fa-leaf text-3xl lg:text-4xl text-sk-yellow"></i>
        </div>
    </div>

    <!-- Main Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <a href="{{ route('admin.youth_registry') }}"
            class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4 border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl sm:text-2xl shrink-0">
                <i class="fas fa-users"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs sm:text-sm text-gray-500 font-medium mb-0.5">Registered Youths</p>
                <h4 class="text-2xl font-bold text-gray-900">{{ number_format($totalYouths) }}</h4>
            </div>
        </a>

        <a href="{{ route('admin.sk_ids.index') }}"
            class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4 border border-gray-100 hover:shadow-md hover:border-amber-200 transition-all">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-xl sm:text-2xl shrink-0">
                <i class="fas fa-id-card"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs sm:text-sm text-gray-500 font-medium mb-0.5">Pending SK IDs</p>
                <h4 class="text-2xl font-bold text-gray-900">{{ number_format($pendingIds) }}</h4>
            </div>
        </a>

        <a href="{{ route('admin.disclosure.index') }}"
            class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4 border border-gray-100 hover:shadow-md hover:border-emerald-200 transition-all">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl sm:text-2xl shrink-0">
                <i class="fas fa-folder-open"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs sm:text-sm text-gray-500 font-medium mb-0.5">Public Disclosures</p>
                <h4 class="text-2xl font-bold text-gray-900">{{ number_format($totalDisclosures) }}</h4>
            </div>
        </a>

        <a href="{{ route('admin.projects.index') }}"
            class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4 border border-gray-100 hover:shadow-md hover:border-purple-200 transition-all">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-xl sm:text-2xl shrink-0">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs sm:text-sm text-gray-500 font-medium mb-0.5">Active Events</p>
                <h4 class="text-2xl font-bold text-gray-900">{{ number_format($activeProjects) }}</h4>
                <p class="text-[11px] text-gray-400">{{ $completedProjects }} completed</p>
            </div>
        </a>
    </div>

    <!-- Demographics Section -->
    <div class="flex items-end justify-between gap-3 mb-3 sm:mb-4 mt-8 sm:mt-10">
        <div>
            <h3 class="text-lg sm:text-xl font-bold text-gray-900">Youth Demographics</h3>
            <p class="text-xs sm:text-sm text-gray-500">Profile of the {{ number_format($totalYouths) }} registered youths in Barangay Poblacion.</p>
        </div>
        <a href="{{ route('admin.youth_registry') }}" class="hidden sm:inline-flex items-center text-xs sm:text-sm font-semibold text-sk-green hover:underline shrink-0">
            View Registry <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">

        <!-- Gender -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h4 class="font-bold text-gray-800 text-sm sm:text-base"><i class="fas fa-venus-mars text-sk-green mr-2"></i>Gender</h4>
            </div>
            <div class="p-5 sm:p-6">
                @if($totalYouths == 0)
                    <p class="text-center text-gray-400 text-sm py-10">No youth data yet.</p>
                @else
                    <div class="relative w-full max-w-[190px] mx-auto">
                        <canvas id="genderChart"></canvas>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="bg-blue-50 rounded-xl p-3 text-center">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Male</p>
                            <p class="text-xl font-black text-blue-700">{{ $maleCount }}</p>
                            <p class="text-[10px] text-blue-600/80">{{ $totalYouths ? round(($maleCount / $totalYouths) * 100) : 0 }}%</p>
                        </div>
                        <div class="bg-pink-50 rounded-xl p-3 text-center">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-pink-600">Female</p>
                            <p class="text-xl font-black text-pink-700">{{ $femaleCount }}</p>
                            <p class="text-[10px] text-pink-600/80">{{ $totalYouths ? round(($femaleCount / $totalYouths) * 100) : 0 }}%</p>
                        </div>
                    </div>
                    @if($otherGenderCount > 0)
                        <p class="text-[11px] text-gray-500 text-center mt-3">{{ $otherGenderCount }} not specified</p>
                    @endif
                @endif
            </div>
        </div>

        <!-- Age Groups -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h4 class="font-bold text-gray-800 text-sm sm:text-base"><i class="fas fa-users-rectangle text-sk-green mr-2"></i>Age Groups</h4>
            </div>
            <div class="p-5 sm:p-6">
                @if($totalYouths == 0)
                    <p class="text-center text-gray-400 text-sm py-10">No youth data yet.</p>
                @else
                    <div class="relative w-full h-56">
                        <canvas id="ageChart"></canvas>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sitio / Purok -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h4 class="font-bold text-gray-800 text-sm sm:text-base"><i class="fas fa-map-marker-alt text-sk-green mr-2"></i>Sitio / Purok</h4>
            </div>
            <div class="p-5 sm:p-6">
                @forelse($purokCounts as $purok => $count)
                    @php $pct = $totalYouths ? round(($count / $totalYouths) * 100) : 0; @endphp
                    <div class="mb-4 last:mb-0">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <p class="text-xs sm:text-sm font-semibold text-gray-700 truncate">{{ $purok }}</p>
                            <p class="text-xs text-gray-500 shrink-0"><span class="font-bold text-gray-900">{{ $count }}</span> ({{ $pct }}%)</p>
                        </div>
                        <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-sk-green rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-400 text-sm py-10">No youth data yet.</p>
                @endforelse
                @if($topPurok)
                    <p class="text-[11px] text-gray-500 mt-4 pt-3 border-t border-gray-100">
                        <i class="fas fa-location-dot text-sk-green mr-1"></i>Most youths live in <span class="font-bold text-gray-700">{{ $topPurok }}</span>.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Event Attendance & SK ID Status -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Event Registrations</p>
            <p class="text-2xl sm:text-3xl font-black text-gray-900 mt-1">{{ number_format($totalRegistrations) }}</p>
            <p class="text-xs text-gray-500 mt-1">All events</p>
        </div>
        <div class="bg-emerald-50 rounded-2xl border border-emerald-100 p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Total Attended</p>
            <p class="text-2xl sm:text-3xl font-black text-emerald-700 mt-1">{{ number_format($totalAttended) }}</p>
            <p class="text-xs text-emerald-700/80 mt-1">Checked in by QR or manual</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Attendance Rate</p>
                <p class="text-lg font-black text-gray-900">{{ $attendanceRate }}%</p>
            </div>
            <div class="w-full h-2 bg-gray-100 rounded-full mt-3 overflow-hidden">
                <div class="h-full bg-sk-green rounded-full" style="width: {{ $attendanceRate }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-2">Attended out of all registrations</p>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">

        <!-- Left: Recent ID Requests -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col">
            <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex justify-between items-center shrink-0">
                <h3 class="font-bold text-gray-800">Recent SK ID Requests</h3>
                <a href="{{ route('admin.sk_ids.index') }}" class="text-sm font-semibold text-sk-green hover:underline">View All</a>
            </div>
            <div class="p-0 overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-600 font-medium">
                        <tr>
                            <th class="px-5 sm:px-6 py-3">Name</th>
                            <th class="px-5 sm:px-6 py-3 hidden sm:table-cell">Address</th>
                            <th class="px-5 sm:px-6 py-3">Date Applied</th>
                            <th class="px-5 sm:px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentRequests as $request)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-5 sm:px-6 py-4 font-medium text-gray-900">{{ $request->first_name }} {{ $request->last_name }}</td>
                                <td class="px-5 sm:px-6 py-4 text-gray-600 truncate max-w-[150px] hidden sm:table-cell" title="{{ $request->address }}">{{ $request->address }}</td>
                                <td class="px-5 sm:px-6 py-4 text-gray-600">{{ $request->created_at->format('M d, Y') }}</td>
                                <td class="px-5 sm:px-6 py-4">
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-md uppercase tracking-wider
                                        {{ $request->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                        {{ $request->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                        {{ $request->status === 'printed' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $request->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                        {{ $request->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500 font-medium">
                                    No recent ID requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: SK ID Status & Quick Actions -->
        <div class="space-y-6 lg:space-y-8">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">SK ID Status</h3>
                </div>
                <div class="p-5 sm:p-6 grid grid-cols-2 gap-3">
                    <div class="bg-amber-50 rounded-xl p-3">
                        <p class="text-[10px] font-bold uppercase text-amber-700">Pending</p>
                        <p class="text-lg font-black text-amber-700">{{ $idStatusCounts['pending'] }}</p>
                    </div>
                    <div class="bg-emerald-50 rounded-xl p-3">
                        <p class="text-[10px] font-bold uppercase text-emerald-700">Approved</p>
                        <p class="text-lg font-black text-emerald-700">{{ $idStatusCounts['approved'] }}</p>
                    </div>
                    <div class="bg-blue-50 rounded-xl p-3">
                        <p class="text-[10px] font-bold uppercase text-blue-700">Printed</p>
                        <p class="text-lg font-black text-blue-700">{{ $idStatusCounts['printed'] }}</p>
                    </div>
                    <div class="bg-red-50 rounded-xl p-3">
                        <p class="text-[10px] font-bold uppercase text-red-700">Rejected</p>
                        <p class="text-lg font-black text-red-700">{{ $idStatusCounts['rejected'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">Quick Actions</h3>
                </div>
                <div class="p-4 sm:p-6 space-y-3">
                    <a href="{{ route('admin.projects.index') }}"
                        class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-xl border border-gray-200 hover:border-sk-green hover:bg-green-50 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-sk-green flex items-center justify-center">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <span class="font-bold text-gray-700 group-hover:text-sk-darkgreen">Create Event</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-sk-green"></i>
                    </a>
                    <a href="{{ route('admin.sk_ids.index') }}"
                        class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-xl border border-gray-200 hover:border-sk-green hover:bg-green-50 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <span class="font-bold text-gray-700 group-hover:text-sk-darkgreen">Review SK IDs</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-sk-green"></i>
                    </a>
                    <a href="{{ route('admin.disclosure.index') }}"
                        class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-xl border border-gray-200 hover:border-sk-green hover:bg-green-50 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                <i class="fas fa-upload"></i>
                            </div>
                            <span class="font-bold text-gray-700 group-hover:text-sk-darkgreen">Upload Document</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-sk-green"></i>
                    </a>
                    <a href="{{ route('admin.suggestions') }}"
                        class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-xl border border-gray-200 hover:border-sk-green hover:bg-green-50 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <span class="font-bold text-gray-700 group-hover:text-sk-darkgreen">Suggestions Box ({{ $totalSuggestions }})</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-sk-green"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mt-6 sm:mt-8">
        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Upcoming & Ongoing Events</h3>
            <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-sk-green hover:underline">Manage Events</a>
        </div>
        <div class="p-4 sm:p-6">
            @forelse ($upcomingEvents as $event)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl border border-gray-100 mb-3 last:mb-0 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-sk-green/10 text-sk-green flex flex-col items-center justify-center shrink-0">
                            <span class="text-[10px] font-bold uppercase leading-none">{{ $event->event_date->format('M') }}</span>
                            <span class="text-base font-black leading-tight">{{ $event->event_date->format('d') }}</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-gray-900 truncate">{{ $event->title }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $event->registrations_count }} registered
                                <span class="mx-1 text-gray-300">|</span>
                                {{ $event->attended_count }} attended
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase rounded-full
                            {{ $event->isOngoing() ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $event->status }}
                        </span>
                        <a href="{{ route('admin.events.registrations', $event) }}"
                            class="px-3 py-1.5 bg-gray-800 text-white rounded-lg hover:bg-black text-xs font-bold transition-colors">
                            Attendance
                        </a>
                        <a href="{{ route('admin.events.attendance_report', $event) }}" target="_blank"
                            class="px-3 py-1.5 bg-sk-green text-white rounded-lg hover:bg-sk-darkgreen text-xs font-bold transition-colors">
                            <i class="fas fa-print"></i>
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 text-sm py-6">No upcoming or ongoing events.</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Hide the welcome banner after 5 seconds
        const banner = document.getElementById('welcome-banner');
        if (banner) {
            setTimeout(function() {
                banner.style.opacity = '0';
                banner.style.maxHeight = banner.scrollHeight + 'px';
                requestAnimationFrame(function() {
                    banner.style.maxHeight = '0px';
                    banner.style.marginBottom = '0px';
                    banner.style.paddingTop = '0px';
                    banner.style.paddingBottom = '0px';
                    banner.style.overflow = 'hidden';
                });
                setTimeout(function() {
                    banner.remove();
                }, 550);
            }, 5000);
        }

        // Gender chart
        const genderEl = document.getElementById('genderChart');
        if (genderEl) {
            new Chart(genderEl.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Male', 'Female'],
                    datasets: [{
                        data: [{{ $maleCount }}, {{ $femaleCount }}],
                        backgroundColor: ['#3b82f6', '#ec4899'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        // Age group chart
        const ageEl = document.getElementById('ageChart');
        if (ageEl) {
            new Chart(ageEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json(array_keys($ageGroups)),
                    datasets: [{
                        label: 'Youths',
                        data: @json(array_values($ageGroups)),
                        backgroundColor: '#166534',
                        borderRadius: 6,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, font: { size: 10 } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { font: { size: 10, weight: 'bold' } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
