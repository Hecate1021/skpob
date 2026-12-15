<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SK Admin - Brgy. Poblacion</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $navItem = 'flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm transition-colors';
    $navIdle = 'text-pink-100 hover:bg-pink-800 hover:text-white';
    $navActive = 'bg-sk-green text-white shadow-md';

    $menu = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'fa-chart-line', 'label' => 'Dashboard'],
        ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'fa-book', 'label' => 'Book Categories'],
        ['route' => 'admin.disclosure.index', 'pattern' => 'admin.disclosure.*', 'icon' => 'fa-folder-open', 'label' => 'Public Disclosure'],
        ['route' => 'admin.projects.index', 'pattern' => 'admin.projects.*', 'icon' => 'fa-calendar-alt', 'label' => 'Projects & Events'],
        ['route' => 'admin.sk_ids.index', 'pattern' => 'admin.sk_ids.*', 'icon' => 'fa-id-card', 'label' => 'SK ID Requests'],
        ['route' => 'admin.youth_registry', 'pattern' => 'admin.youth_registry', 'icon' => 'fa-users', 'label' => 'Youth Registry'],
        ['route' => 'admin.suggestions', 'pattern' => 'admin.suggestions', 'icon' => 'fa-lightbulb', 'label' => 'Suggestions Box'],
    ];
@endphp

<body class="font-sans antialiased bg-gray-100 text-gray-900 min-h-screen lg:h-screen lg:overflow-hidden">
    <x-flash />

    <!-- Mobile backdrop for the sidebar -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()"
        class="hidden lg:hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-40"></div>

    <div class="flex min-h-screen lg:h-screen lg:overflow-hidden">

        <!-- Sidebar -->
        <aside id="admin-sidebar"
            class="fixed lg:static inset-y-0 left-0 z-50 w-72 lg:w-64 bg-sk-darkgreen text-white flex flex-col shadow-2xl shrink-0
                -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out">
            <div class="h-16 lg:h-20 flex items-center justify-between border-b border-pink-800 px-4 gap-3">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-sk-green font-bold text-lg border-2 border-sk-yellow">
                        SK
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-lg leading-tight text-sk-yellow">Poblacion</span>
                        <span class="text-[10px] uppercase tracking-widest text-pink-300">Admin Portal</span>
                    </div>
                </div>
                <button type="button" onclick="toggleSidebar()"
                    class="lg:hidden w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="grow p-3 sm:p-4 space-y-1.5 overflow-y-auto">
                @foreach ($menu as $item)
                    <a href="{{ route($item['route']) }}"
                        class="{{ $navItem }} {{ request()->routeIs($item['pattern']) ? $navActive : $navIdle }}">
                        <i class="fas {{ $item['icon'] }} w-5 text-center"></i> {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="p-3 sm:p-4 border-t border-pink-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-300 hover:bg-red-500 hover:text-white font-semibold text-sm transition-colors">
                        <i class="fas fa-right-from-bracket w-5 text-center"></i> Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden">

            <!-- Topbar -->
            <header class="h-16 lg:h-20 bg-white shadow-sm flex items-center justify-between gap-3 px-3 sm:px-6 lg:px-8 z-30 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleSidebar()" aria-label="Open menu"
                        class="lg:hidden w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-gray-50 border border-gray-200 text-gray-700 hover:text-sk-green transition-colors">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h2 class="text-base sm:text-lg lg:text-xl font-bold text-gray-800 truncate">
                            @yield('header_title', 'Dashboard')</h2>
                        <p class="hidden sm:block text-[11px] text-gray-500 font-semibold uppercase tracking-wider">SK
                            Poblacion Admin</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-bold text-gray-800 truncate max-w-[160px]">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-sk-green uppercase font-semibold">{{ Auth::user()->role }}</p>
                    </div>
                    <div
                        class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-sk-yellow text-sk-darkgreen flex items-center justify-center font-bold text-base lg:text-lg uppercase">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-3 sm:p-6 lg:p-8 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar) return;
            sidebar.classList.toggle('-translate-x-full');
            if (backdrop) backdrop.classList.toggle('hidden');
        }

        // Open and close the shared modals
        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (!document.querySelector('[data-modal]:not(.hidden)')) {
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-modal]:not(.hidden)').forEach(function (m) {
                    closeModal(m.id);
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
