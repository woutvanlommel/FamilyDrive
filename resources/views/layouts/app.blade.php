<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FamilyDrive</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-gray-900 text-white flex flex-col fixed h-screen left-0 top-0 overflow-y-auto z-40 md:relative md:translate-x-0 -translate-x-full transition-transform">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-800">
                <a href="/" class="text-2xl font-bold text-blue-400">FamilyDrive</a>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : '' }}">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Dashboard
                        </span>
                    </a>

                    <a href="{{ route('households.index') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition {{ request()->routeIs('households.*') ? 'bg-blue-600 text-white' : '' }}">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9M9 5l3-3m0 0l3 3m-3-3v12" />
                            </svg>
                            Households
                        </span>
                    </a>

                    <a href="{{ route('cars.index') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition {{ request()->routeIs('cars.*') ? 'bg-blue-600 text-white' : '' }}">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12M8 7a2 2 0 100-4H8m0 4v10m0-10L4 7m16 0l4 0M4 17h16M4 17a2 2 0 100 4h16a2 2 0 100-4" />
                            </svg>
                            Cars
                        </span>
                    </a>

                    <a href="{{ route('bookings.index') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition {{ request()->routeIs('bookings.*') ? 'bg-blue-600 text-white' : '' }}">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Bookings
                        </span>
                    </a>

                    <a href="{{ route('users.index') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : '' }}">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2z" />
                            </svg>
                            Users
                        </span>
                    </a>

                    <a href="{{ route('approval-rules.index') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition {{ request()->routeIs('approval-rules.*') ? 'bg-blue-600 text-white' : '' }}">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Rules
                        </span>
                    </a>
                @endauth
            </nav>

            <!-- User Section -->
            @auth
                <div class="border-t border-gray-800 p-4">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-white">{{ Auth::user()->fullName }}</p>
                            <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg transition text-sm">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <div class="border-t border-gray-800 p-4 space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg transition text-sm">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                        Register
                    </a>
                </div>
            @endauth
        </aside>

        <!-- Mobile Toggle Button -->
        <button id="sidebar-toggle" class="md:hidden fixed bottom-6 right-6 bg-blue-600 text-white p-3 rounded-full shadow-lg z-50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col md:ml-0">
            <!-- Top Bar (Mobile) -->
            <div class="md:hidden bg-white border-b border-gray-200 px-4 py-4">
                <h1 class="text-lg font-bold text-gray-900">FamilyDrive</h1>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-auto">
                <div class="@yield('wrapperClass', 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8')">
                    <!-- Flash Messages -->
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Content -->
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        // Close sidebar when a link is clicked
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
            });
        });
    </script>
</body>
</html>