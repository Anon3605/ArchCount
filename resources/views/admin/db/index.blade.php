@extends('layouts.app')

@section('title', 'Database Tables')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-6 animate-fade-in-down">Database Tables</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 animate-fade-in-up">Browse available tables in the database (read-only access).</p>

        <!-- Table List -->
        <div class="relative overflow-x-auto scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
            <div class="flex flex-col md:grid md:grid-cols-3 gap-4 min-w-[700px]">
                @forelse($tables as $table)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 animate-fade-in-up animation-delay-200">
                        <h5 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">{{ $table }}</h5>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">View detailed records of this table.</p>
                        <a href="{{ route('admin.db.show', $table) }}"
                           class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                            View Table
                        </a>
                    </div>
                @empty
                    <div class="col-span-full p-4 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-lg shadow-md animate-fade-in-up">
                        No tables found in the database.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection