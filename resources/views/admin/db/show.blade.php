@extends('layouts.app')

@section('title', 'Table: {{ $table }}')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-6 animate-fade-in-down">Table: {{ $table }}</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 animate-fade-in-up">View and navigate the records of {{ $table }} (read-only).</p>

        <!-- Table Display -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg animate-fade-in-up animation-delay-200">
            <div class="relative overflow-x-auto overflow-y-auto max-h-[60vh] scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                <table class="min-w-[700px] w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700">
                            @foreach($columns as $col)
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold">{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                @foreach($columns as $col)
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $row->$col ?? 'N/A' }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) }}" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="mt-4">
                {{ $rows->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endsection