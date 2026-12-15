@extends('layouts.admin')

@section('header_title', 'Event Registrations & Attendance')

@section('content')

    <!-- Event Summary -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-5 sm:mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.projects.index') }}"
                    class="text-sm font-bold text-gray-500 hover:text-sk-green transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Projects & Events
                </a>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mt-2 leading-tight">{{ $project->title }}</h3>
                <p class="text-sm text-gray-600 mt-1">
                    <i class="far fa-calendar-alt text-sk-green mr-1"></i>
                    Event day: <span class="font-bold">{{ $project->event_date?->format('F d, Y') }}</span>
                    <span class="mx-2 text-gray-300">|</span>
                    Registration: <span class="font-bold">{{ $project->registrationWindowLabel() }}</span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-block px-3 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full
                    {{ $project->isRegistrationOpen() ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $project->isRegistrationOpen() ? 'Registration open' : 'Registration closed' }}
                </span>
                <a href="{{ route('admin.events.attendance_report', $project) }}" target="_blank"
                    class="inline-flex items-center px-3 py-2 text-xs font-bold rounded-lg bg-sk-green text-white hover:bg-sk-darkgreen transition-colors shadow-sm">
                    <i class="fas fa-print mr-2"></i> Print Attendance Report
                </a>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-2 sm:gap-4 mt-5 sm:mt-6">
            <div class="bg-gray-50 rounded-xl p-3 sm:p-4 border border-gray-100">
                <p class="text-[10px] sm:text-xs font-bold uppercase text-gray-500">Registered</p>
                <p class="text-2xl sm:text-3xl font-black text-gray-900">{{ $total }}</p>
            </div>
            <div class="bg-emerald-50 rounded-xl p-3 sm:p-4 border border-emerald-100">
                <p class="text-[10px] sm:text-xs font-bold uppercase text-emerald-700">Attended</p>
                <p class="text-2xl sm:text-3xl font-black text-emerald-700">{{ $attended }}</p>
            </div>
            <div class="bg-amber-50 rounded-xl p-3 sm:p-4 border border-amber-100">
                <p class="text-[10px] sm:text-xs font-bold uppercase text-amber-700">Not scanned</p>
                <p class="text-2xl sm:text-3xl font-black text-amber-700">{{ $total - $attended }}</p>
            </div>
        </div>
    </div>

    <!-- QR Attendance Scanner -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-5 sm:mb-6">
        <h4 class="font-bold text-gray-800 mb-1 text-base sm:text-lg"><i
                class="fas fa-qrcode text-sk-green mr-2"></i> Scan SK ID QR Code</h4>
        <p class="text-sm text-gray-500 mb-4">Scan the QR code printed on the youth's SK ID. A handheld scanner types the code
            into the box, or use the camera on this device.</p>

        <form action="{{ route('admin.events.attendance', $project) }}" method="POST" id="scan-form"
            class="flex flex-col sm:flex-row gap-3">
            @csrf
            <input type="text" name="code" id="scan-code" autocomplete="off" autofocus
                placeholder="e.g. SKPOB-26-0001"
                class="min-w-0 flex-grow px-4 py-3 border border-gray-300 rounded-lg focus:border-sk-green focus:ring-2 focus:ring-sk-green/30 font-mono text-base sm:text-lg uppercase">
            <button type="submit"
                class="px-6 py-3 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors shadow-sm">
                <i class="fas fa-check mr-1"></i> Record Attendance
            </button>
            <button type="button" onclick="toggleCamera()"
                class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-camera mr-1"></i> Use Camera
            </button>
        </form>

        <div id="qr-reader" class="mt-4 hidden max-w-sm mx-auto"></div>
        <p id="camera-status" class="mt-2 text-sm text-gray-500 hidden"></p>
    </div>

    <!-- Registrants List -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-5 border-b pb-4">
            <h4 class="font-bold text-gray-800 text-lg">Registered Youths</h4>

            <form action="{{ route('admin.events.registrations', $project) }}" method="GET" class="w-full md:w-1/3 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or contact..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:border-sk-green focus:ring-1 focus:ring-sk-green text-sm">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Youth</th>
                        <th class="px-4 py-3 hidden sm:table-cell">Contact</th>
                        <th class="px-4 py-3">SK ID Number</th>
                        <th class="px-4 py-3 hidden lg:table-cell">Registered On</th>
                        <th class="px-4 py-3">Attendance</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($registrations as $registration)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3">
                                <p class="font-bold text-gray-900">{{ $registration->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $registration->user->email }}</p>
                            </td>
                            <td class="px-4 py-3 hidden sm:table-cell">
                                <p class="text-gray-700 font-medium">{{ $registration->user->contact_number ?? '—' }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-700">
                                {{ $registration->user->latestSkIdRequest?->idNumber() ?? 'No SK ID' }}
                            </td>
                            <td class="px-4 py-3 text-gray-600 text-xs hidden lg:table-cell">
                                {{ $registration->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($registration->isAttended())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        <i class="fas fa-check-circle mr-1"></i> Attended
                                    </span>
                                    <p class="text-[10px] text-gray-500 mt-1">{{ $registration->attended_at?->format('h:i A') }}</p>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-700 border border-amber-200">
                                        Not yet
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.events.registrations.update', [$project, $registration]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-md text-xs font-bold transition-colors shadow-sm {{ $registration->isAttended() ? 'bg-gray-100 text-gray-700 hover:bg-gray-200' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white' }}">
                                        {{ $registration->isAttended() ? 'Undo' : 'Check in' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                    <i class="fas fa-users-slash text-2xl"></i>
                                </div>
                                <p class="text-gray-500 font-medium">No youths registered for this event yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $registrations->links() }}
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const scanForm = document.getElementById('scan-form');
        const scanCode = document.getElementById('scan-code');
        const scannerDiv = document.getElementById('qr-reader');
        const cameraStatus = document.getElementById('camera-status');
        let html5QrCode = null;
        let cameraOn = false;

        function toggleCamera() {
            if (cameraOn) {
                stopCamera();
                return;
            }

            if (typeof Html5Qrcode === 'undefined') {
                cameraStatus.classList.remove('hidden');
                cameraStatus.textContent = 'The camera scanner could not load. Type or scan the ID code instead.';
                return;
            }

            html5QrCode = new Html5Qrcode('qr-reader');
            cameraStatus.classList.remove('hidden');
            cameraStatus.textContent = 'Starting camera...';
            scannerDiv.classList.remove('hidden');

            html5QrCode.start({ facingMode: 'environment' }, { fps: 10, qrbox: 250 },
                function (decodedText) {
                    scanCode.value = decodedText;
                    stopCamera();
                    cameraStatus.textContent = 'Scanned ' + decodedText + '. Recording attendance...';
                    scanForm.submit();
                },
                function () {
                    // Ignore frames without a QR code
                }
            ).then(function () {
                cameraOn = true;
                cameraStatus.textContent = 'Point the camera at the QR code on the SK ID.';
            }).catch(function () {
                cameraStatus.textContent = 'Camera is not available on this device. Type or use a handheld scanner instead.';
                scannerDiv.classList.add('hidden');
            });
        }

        function stopCamera() {
            if (html5QrCode && cameraOn) {
                html5QrCode.stop().then(function () {
                    html5QrCode.clear();
                    cameraOn = false;
                    scannerDiv.classList.add('hidden');
                }).catch(function () {
                    cameraOn = false;
                });
            } else {
                scannerDiv.classList.add('hidden');
            }
        }
    </script>
@endsection
