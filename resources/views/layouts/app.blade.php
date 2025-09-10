<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app('request')->segment(1, 'en')) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ArchCount-Project | @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
</head>
<body class="antialiased bg-gradient-to-br from-blue-900 via-gray-900 to-black min-h-screen relative overflow-hidden">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-black opacity-50 z-0"></div>

    <!-- Particle Canvas -->
    <canvas id="particles-js" class="absolute inset-0 z-0"></canvas>

    <!-- Navigation Bar -->
    <nav class="bg-white dark:bg-gray-800 shadow-lg">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('architect.dashboard') }}" class="text-xl font-bold text-gray-800 dark:text-gray-200">ArchCount</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600 dark:text-gray-300">Welcome, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-300">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="relative z-10">
        @yield('content')
    </div>
</body>
</html>