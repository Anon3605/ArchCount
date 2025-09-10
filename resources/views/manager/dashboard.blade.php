@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-6 animate-fade-in-down">Manager Dashboard</h1>

        <!-- Projects -->
        @if($projects->isEmpty())
            <div class="mb-4 p-4 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-lg shadow-md animate-fade-in-up">
                No projects available. Create a new project to get started!
            </div>
        @else
            @foreach($projects as $project)
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg mb-4 animate-fade-in-up animation-delay-200">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">{{ $project->title }}</h2>
                    <p class="text-gray-600 dark:text-gray-400">Revenue: {{ number_format($summaries[$project->id]['revenue'] ?? 0, 2) }}</p>
                    <p class="text-gray-600 dark:text-gray-400">Expense: {{ number_format($summaries[$project->id]['expense'] ?? 0, 2) }}</p>
                    <p class="text-gray-600 dark:text-gray-400">Net: {{ number_format($summaries[$project->id]['net'] ?? 0, 2) }}</p>
                    <p class="text-gray-600 dark:text-gray-400">
                        <strong>Assigned Architects:</strong>
                        @if($project->architects->isEmpty())
                            None
                        @else
                            {{ $project->architects->pluck('name')->join(', ') }}
                        @endif
                    </p>
                </div>
            @endforeach
        @endif

        <!-- Navigation -->
        <div class="flex space-x-4 mb-6 animate-fade-in-up">
            <a href="{{ route('manager.dashboard') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                Dashboard
            </a>
            <a href="{{ route('manager.attendance.index') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                Attendance Sheet
            </a>
            <a href="{{ route('manager.projects.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                Create Project
            </a>
        </div>

        <!-- Announcements -->
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-200 mb-4 animate-fade-in-down">Announcements</h2>
        @forelse ($announcements as $announcement)
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg mb-4 animate-fade-in-up animation-delay-200">
                <h5 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">{{ $announcement->title }}</h5>
                <p class="text-gray-600 dark:text-gray-400">{{ $announcement->body }}</p>
                <p class="text-gray-600 dark:text-gray-400">Start: {{ $announcement->start_at }} | End: {{ $announcement->end_at ?? 'No end date' }}</p>
                <p class="text-gray-600 dark:text-gray-400">Active: {{ $announcement->is_active ? 'Yes' : 'No' }}</p>
            </div>
        @empty
            <p class="text-gray-600 dark:text-gray-400">No announcements yet.</p>
        @endforelse

        <a href="{{ route('manager.announcements.create') }}"
           class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300 animate-fade-in-up">
            Create Announcement
        </a>
    </div>
@endsection