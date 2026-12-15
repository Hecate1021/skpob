<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('header_title', 'Kabataan Portal') - SK Brgy. Poblacion</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.jpg') }}">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $user = Auth::user();
    $isDashboard = request()->routeIs('dashboard');
    $isSkId = request()->routeIs('sk_id.*');
    $isEvents = request()->routeIs('events.*');
    $isSettings = request()->routeIs('profile.*');

    $navItem = 'flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm transition-colors';
    $navIdle = 'text-emerald-100 hover:bg-white/10 hover:text-white';
    $navActive = 'bg-white text-sk-darkgreen shadow-md';
@endphp

<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen lg:h-screen lg:overflow-hidden print:block print:h-auto print:overflow-visible">
    <x-flash />

    <!-- Mobile backdrop for the sidebar -->
    <div id="sidebar-backdrop" onclick="toggleUserSidebar()"
        class="hidden lg:hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-40 print:hidden"></div>

    <div class="flex min-h-screen lg:h-screen lg:overflow-hidden print:block print:h-auto print:min-h-0">
        <!-- Sidebar -->
        <aside id="user-sidebar"
            class="fixed lg:static inset-y-0 left-0 z-50 w-72 lg:w-64 bg-sk-darkgreen text-white flex flex-col shadow-2xl shrink-0
                -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out print:hidden">
            <div class="h-16 lg:h-20 flex items-center justify-between border-b border-white/10 px-4 gap-3">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 min-w-0">
                    <div
                        class="w-10 h-10 shrink-0 rounded-full bg-white flex items-center justify-center border-2 border-sk-yellow overflow-hidden">
                        <img src="{{ asset('images/logo.jpg') }}" alt="SK Logo" class="w-full h-full object-cover">
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-bold text-base leading-tight text-sk-yellow truncate">Poblacion</span>
                        <span class="text-[10px] uppercase tracking-widest text-emerald-200">Youth Portal</span>
                    </div>
                </a>
                <button type="button" onclick="toggleUserSidebar()"
                    class="lg:hidden w-9 h-9 shrink-0 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="grow p-3 sm:p-4 space-y-1.5 overflow-y-auto">
                <p class="px-4 pt-1 pb-2 text-[10px] font-bold uppercase tracking-widest text-emerald-200/70">Menu</p>

                <a href="{{ route('dashboard') }}"
                    class="{{ $navItem }} {{ $isDashboard ? $navActive : $navIdle }}">
                    <i class="fas fa-house w-5 text-center"></i> Dashboard
                </a>
                <a href="{{ route('sk_id.apply') }}"
                    class="{{ $navItem }} {{ $isSkId ? $navActive : $navIdle }}">
                    <i class="fas fa-id-card w-5 text-center"></i> My SK ID
                </a>
                <a href="{{ route('events.my') }}"
                    class="{{ $navItem }} {{ $isEvents ? $navActive : $navIdle }}">
                    <i class="fas fa-calendar-check w-5 text-center"></i> My Events
                </a>
                <a href="{{ route('profile.edit') }}"
                    class="{{ $navItem }} {{ $isSettings ? $navActive : $navIdle }}">
                    <i class="fas fa-gear w-5 text-center"></i> Settings
                </a>

                <p class="px-4 pt-4 pb-2 text-[10px] font-bold uppercase tracking-widest text-emerald-200/70">Public</p>

                <a href="{{ route('landing') }}" class="{{ $navItem }} {{ $navIdle }}">
                    <i class="fas fa-globe w-5 text-center"></i> Home Page
                </a>
                <a href="{{ route('landing') }}#projects" class="{{ $navItem }} {{ $navIdle }}">
                    <i class="fas fa-calendar-plus w-5 text-center"></i> Events
                </a>
                <a href="{{ route('landing') }}#disclosure" class="{{ $navItem }} {{ $navIdle }}">
                    <i class="fas fa-folder-open w-5 text-center"></i> Documents
                </a>
            </nav>

            <div class="p-3 sm:p-4 border-t border-white/10 space-y-2">
                <div class="flex items-center gap-3 px-2 py-2 rounded-xl bg-white/5">
                    <span
                        class="w-9 h-9 shrink-0 rounded-full bg-sk-yellow text-sk-darkgreen flex items-center justify-center text-sm font-black uppercase">{{ substr($user->name ?? 'Y', 0, 1) }}</span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-white truncate">{{ $user->name ?? 'Youth User' }}</p>
                        <p class="text-[11px] text-emerald-200 truncate">{{ $user->email ?? '' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-200 hover:bg-red-500 hover:text-white font-semibold text-sm transition-colors">
                        <i class="fas fa-right-from-bracket w-5 text-center"></i> Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden print:block print:h-auto">
            <!-- Topbar -->
            <header
                class="h-16 lg:h-20 bg-white shadow-sm flex items-center justify-between gap-3 px-3 sm:px-6 lg:px-8 z-30 shrink-0 print:hidden">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleUserSidebar()" aria-label="Open menu"
                        class="lg:hidden w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-gray-50 border border-gray-200 text-gray-700 hover:text-sk-green transition-colors">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg lg:text-xl font-bold text-gray-800 truncate">
                            @yield('header_title', 'Kabataan Portal')</h1>
                        <p class="hidden sm:block text-[11px] text-gray-500 font-semibold uppercase tracking-wider">
                            SK Brgy. Poblacion</p>
                    </div>
                </div>

                <a href="{{ route('landing') }}"
                    class="shrink-0 inline-flex items-center gap-2 rounded-xl bg-green-50 border border-green-100 px-3 py-2 text-xs sm:text-sm font-bold text-sk-green hover:bg-sk-green hover:text-white transition-colors">
                    <i class="fas fa-globe"></i><span class="hidden sm:inline">Public Website</span>
                </a>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-3 sm:p-6 lg:p-8 bg-gray-50 print:overflow-visible print:p-0 print:bg-white">
                <div class="w-full max-w-5xl mx-auto">
                    @hasSection('header_subtitle')
                        <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6 print:hidden">@yield('header_subtitle')</p>
                    @endif

                    @yield('content')
                </div>
            </main>

            <!-- Simple Footer -->
            <footer
                class="bg-white border-t border-gray-200 py-4 text-center text-[11px] sm:text-xs text-gray-500 font-medium print:hidden">
                © {{ date('Y') }} Sangguniang Kabataan of Brgy. Poblacion. All rights reserved.
            </footer>
        </div>
    </div>

    <script>
        function toggleUserSidebar() {
            const sidebar = document.getElementById('user-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar) return;
            sidebar.classList.toggle('-translate-x-full');
            if (backdrop) backdrop.classList.toggle('hidden');
        }
    </script>

    @stack('scripts')
</body>

</html>
