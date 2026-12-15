@extends('layouts.user')

@section('header_title', 'My Events')
@section('header_subtitle', 'Events you joined, your attendance, and events open for registration.')

@section('content')
    @php
        $joinedCount = $registrations->count();
        $attendedCount = $registrations->filter(fn($r) => $r->isAttended())->count();
    @endphp

    {{-- Summary --}}
    <div class="grid grid-cols-3 gap-3 sm:gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-3 sm:p-5">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-gray-500">Joined</p>
            <p class="text-2xl sm:text-3xl font-black text-gray-900 mt-1">{{ $joinedCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm p-3 sm:p-5">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-emerald-600">Attended</p>
            <p class="text-2xl sm:text-3xl font-black text-emerald-600 mt-1">{{ $attendedCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-3 sm:p-5">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-amber-600">Open now</p>
            <p class="text-2xl sm:text-3xl font-black text-amber-600 mt-1">{{ $openEvents->count() }}</p>
        </div>
    </div>

    {{-- Events the youth already joined --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
            <h3 class="font-bold text-gray-900 text-base sm:text-lg"><i
                    class="fas fa-ticket-alt text-sk-green mr-2"></i>Events I Joined</h3>
            <span
                class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-gray-500 bg-gray-50 border border-gray-200 rounded-full px-2.5 py-1">{{ $joinedCount }}</span>
        </div>

        @forelse ($registrations as $registration)
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 sm:px-6 py-4 border-b border-gray-100 last:border-0 hover:bg-gray-50 transition-colors">
                <div class="min-w-0">
                    <p class="font-bold text-gray-900 leading-tight">{{ $registration->project->title }}</p>
                    <p class="text-xs text-gray-500 mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span><i class="far fa-calendar-alt text-sk-green mr-1"></i>{{ $registration->project->event_date?->format('M d, Y') }}</span>
                        <span class="text-gray-300 hidden sm:inline">|</span>
                        <span>Registered {{ $registration->created_at->format('M d, Y') }}</span>
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if ($registration->isAttended())
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-700 border border-emerald-200">
                            <i class="fas fa-check-circle mr-1"></i> Attended
                        </span>
                    @else
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-blue-100 text-blue-700 border border-blue-200">
                            <i class="fas fa-ticket-alt mr-1"></i> Registered
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-10 sm:py-14 px-4">
                <div class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                    <i class="fas fa-calendar-plus text-xl"></i>
                </div>
                <p class="text-gray-600 font-bold">You have not joined any event yet.</p>
                <p class="text-sm text-gray-500 mt-1">Pick an event below to register.</p>
            </div>
        @endforelse
    </div>

    {{-- Events that are open for registration --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900 text-base sm:text-lg"><i
                    class="fas fa-calendar-plus text-sk-green mr-2"></i>Open for Registration</h3>
            <p class="text-xs text-gray-500 mt-1">Registration dates are inclusive. The list closes on the last day.</p>
        </div>

        <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($openEvents as $project)
                <div
                    class="border border-gray-100 rounded-xl p-4 sm:p-5 bg-gray-50 flex flex-col hover:border-sk-green/40 hover:shadow-md transition-all">
                    <p class="text-[11px] font-bold text-sk-green uppercase tracking-wider">
                        {{ $project->event_date?->format('F d, Y') }}</p>
                    <h4 class="font-bold text-gray-900 text-base sm:text-lg leading-tight mt-1">{{ $project->title }}
                    </h4>
                    <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $project->description }}</p>
                    <p class="text-xs text-gray-500 mt-3">
                        <i class="fas fa-clock text-sk-green mr-1"></i>
                        Registration: {{ $project->registrationWindowLabel() }}
                    </p>

                    <button type="button"
                        class="reg-open-btn mt-4 w-full py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors
                            flex items-center justify-center gap-2"
                        data-action="{{ route('events.register', $project) }}"
                        data-title="{{ $project->title }}"
                        data-date="{{ $project->event_date?->format('F d, Y') }}"
                        data-window="{{ $project->registrationWindowLabel() }}">
                        <i class="fas fa-check"></i> Register
                    </button>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-gray-500">
                    <i class="fas fa-calendar-times text-2xl text-gray-300 mb-2 block"></i>
                    <p class="text-sm font-medium">No events are open for registration right now.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Confirm registration modal --}}
    <div id="reg-modal" class="fixed inset-0 z-[200] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/70 backdrop-blur-sm" onclick="closeRegModal()"></div>

        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-gray-100 flex items-start gap-3">
                <div class="w-11 h-11 rounded-full bg-emerald-50 text-sk-green flex items-center justify-center shrink-0">
                    <i class="fas fa-calendar-check text-lg"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="font-bold text-gray-900 text-lg leading-tight">Confirm registration</h3>
                    <p class="text-xs text-gray-500 mt-1">Your spot is saved to your account.</p>
                </div>
                <button type="button" onclick="closeRegModal()" aria-label="Close"
                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center shrink-0">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-5 sm:p-6">
                <p id="reg-modal-title" class="font-bold text-gray-900 text-base"></p>
                <p id="reg-modal-date" class="text-sm text-gray-600 mt-1"></p>
                <p id="reg-modal-window" class="text-xs text-gray-500 mt-2"></p>

                <form id="reg-modal-form" method="POST" action="" class="mt-5 flex flex-col sm:flex-row gap-2.5">
                    @csrf
                    <button type="button" onclick="closeRegModal()"
                        class="order-2 sm:order-1 flex-1 py-3 rounded-lg bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition-colors">Cancel</button>
                    <button type="submit"
                        class="order-1 sm:order-2 flex-1 py-3 rounded-lg bg-sk-green text-white font-bold hover:bg-sk-darkgreen transition-colors shadow-sm">
                        Yes, register <i class="fas fa-arrow-right ml-1 text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const regModal = document.getElementById('reg-modal');

        function openRegModal(button) {
            document.getElementById('reg-modal-title').textContent = button.dataset.title || '';
            document.getElementById('reg-modal-date').textContent = button.dataset.date || '';
            document.getElementById('reg-modal-window').textContent = 'Registration: ' + (button.dataset.window || '');
            document.getElementById('reg-modal-form').action = button.dataset.action || '';
            regModal.classList.remove('hidden');
            regModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeRegModal() {
            regModal.classList.add('hidden');
            regModal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.reg-open-btn').forEach(function(button) {
            button.addEventListener('click', function() {
                openRegModal(button);
            });
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && !regModal.classList.contains('hidden')) closeRegModal();
        });
    </script>
@endpush
