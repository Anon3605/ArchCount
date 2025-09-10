@extends('layouts.app')

@section('title', 'Attendance Logs')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">Attendance Logs</h1>

        @if ($attendanceLogs->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg animate-fade-in-up animation-delay-200">
                <div class="relative overflow-x-auto overflow-y-auto max-h-[60vh] scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                    <table class="min-w-[700px] w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700">
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">User Name</th>
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Login At</th>
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Logout At</th>
                                <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendanceLogs as $log)
                                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $log->user->name ?? 'Unknown User' }}</td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $log->login_at }}</td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $log->logout_at ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $log->ip }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $attendanceLogs->links('pagination::tailwind') }}
                </div>
            </div>
        @else
            <div class="mb-4 p-4 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-lg shadow-md animate-fade-in-up">
                No attendance logs found.
            </div>
        @endif
    </div>
@endsection