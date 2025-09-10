@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">Manage Users</h1>

        <!-- Success/Error Alerts -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg shadow-md animate-fade-in-up">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-lg shadow-md animate-fade-in-up">
                {{ session('error') }}
            </div>
        @endif

        <!-- Create Button -->
        <div class="mb-6">
            <a href="{{ route('admin.users.create') }}"
               class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300 animate-fade-in-up">
                Create New User
            </a>
        </div>

        <!-- Users Table -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg animate-fade-in-up animation-delay-200">
            <div class="relative overflow-x-auto scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                <table class="min-w-[700px] w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700">
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-1/12">ID</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Display Name</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Email</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-2/12">Role</th>
                            <th class="px-4 py-3 text-left text-gray-600 dark:text-gray-300 font-semibold w-3/12">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $user->id }}</td>
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $user->display_name }}</td>
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $user->email }}</td>
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ ucfirst($user->role) }}</td>
                                <td class="px-4 py-3 flex space-x-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200"
                                                onclick="return confirm('Are you sure you want to delete this user?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="mt-4">
                {{ $users->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endsection