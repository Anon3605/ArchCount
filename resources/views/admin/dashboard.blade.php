@extends('layouts.app')

@section('title', 'IT Analyst Dashboard')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-6 animate-fade-in-down">IT Analyst Dashboard</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 animate-fade-in-up">Welcome, {{ auth()->user()->display_name }}! Manage system resources below.</p>

        <!-- Tab Navigation -->
        <div class="flex border-b border-gray-200 dark:border-gray-700 mb-6">
            <button class="px-4 py-2 text-gray-600 dark:text-gray-300 font-semibold border-b-2 border-transparent hover:border-blue-600 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-300 active-tab"
                    id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab" aria-controls="users" aria-selected="true">
                User Management
            </button>
            <button class="px-4 py-2 text-gray-600 dark:text-gray-300 font-semibold border-b-2 border-transparent hover:border-blue-600 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-300"
                    id="db-tab" data-bs-toggle="tab" data-bs-target="#db" type="button" role="tab" aria-controls="db" aria-selected="false">
                Database Browser
            </button>
        </div>

        <!-- Tab Content -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg animate-fade-in-up animation-delay-200">
            <div class="tab-content" id="adminTabContent">
                <div class="tab-pane fade show active" id="users" role="tabpanel" aria-labelledby="users-tab">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">User Management</h2>
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300 mb-4">
                        View & Manage Users
                    </a>
                    <p class="text-gray-600 dark:text-gray-400">Create, edit, or delete Manager and Architect accounts here. No public registration is allowed.</p>
                </div>
                <div class="tab-pane fade" id="db" role="tabpanel" aria-labelledby="db-tab">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Database Browser</h2>
                    <a href="{{ route('admin.db.index') }}"
                       class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300 mb-4">
                        Browse Database
                    </a>
                    <p class="text-gray-600 dark:text-gray-400">View all tables in the database (read-only for safety).</p>
                </div>
            </div>
        </div>
    </div>
@endsection