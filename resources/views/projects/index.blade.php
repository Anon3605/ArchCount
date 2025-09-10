@extends('layouts.app')

@section('title', 'Project Summaries')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">Project Summaries</h1>

        @forelse($projects as $project)
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg mb-4 animate-fade-in-up animation-delay-200">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ $project->title }}</h2>
                <div class="relative overflow-x-auto overflow-y-auto max-h-[60vh] scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                    <table class="min-w-[700px] w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700">
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Architect</th>
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-2/12">Revenue</th>
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-2/12">Expense</th>
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-2/12">Net</th>
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($project->summaries as $summary)
                                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $summary->architect->name ?? 'Unassigned' }}</td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $summary->revenue }}</td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $summary->expense }}</td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $summary->revenue - $summary->expense }}</td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $summary->notes ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="mb-4 p-4 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-lg shadow-md animate-fade-in-up">
                No projects found.
            </div>
        @endforelse
    </div>
@endsection