<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app('request')->segment(1, 'en')) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to ArchCount-Project</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gradient-to-br from-blue-900 via-gray-900 to-black min-h-screen flex items-center justify-center relative overflow-hidden">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-black opacity-50 z-0"></div>

    <!-- Particle Canvas (Optional) -->
    <canvas id="particles-js" class="absolute inset-0 z-0"></canvas>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Title with Fade-In Animation -->
        <h1 class="text-4xl sm:text-5xl font-bold text-white text-center mb-12 animate-fade-in-down">
            Welcome to ArchCount-Project
        </h1>

        <!-- Role Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <a href="{{ route('it_analyst.login') }}"
               class="block bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition-all duration-300 animate-fade-in-up">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 text-center">IT Analyst (Admin)</h2>
                <p class="text-gray-600 dark:text-gray-400 text-center mt-2">Manage system settings and user roles</p>
            </a>
            <a href="{{ route('manager.login') }}"
               class="block bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition-all duration-300 animate-fade-in-up animation-delay-200">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 text-center">Manager</h2>
                <p class="text-gray-600 dark:text-gray-400 text-center mt-2">Oversee projects and announcements</p>
            </a>
            <a href="{{ route('architect.login') }}"
               class="block bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition-all duration-300 animate-fade-in-up animation-delay-400">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 text-center">Architect</h2>
                <p class="text-gray-600 dark:text-gray-400 text-center mt-2">Collaborate on projects and communicate</p>
            </a>
        </div>
    </div>
</body>
</html>