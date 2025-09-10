@extends('layouts.app')

@section('title', 'My Entries')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">My Entries</h1>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg animate-fade-in-up animation-delay-200">
            <div class="relative overflow-x-auto overflow-y-auto max-h-[60vh] scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                <table class="min-w-[700px] w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700">
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Project</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-2/12">Type</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-2/12">Amount</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Note</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-2/12">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                            <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $entry->project->title }}</td>
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ ucfirst($entry->type) }}</td>
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $entry->amount }}</td>
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $entry->note ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('architect.entries.edit', $entry) }}"
                                       class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">No entries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $entries->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endsection