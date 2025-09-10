@extends('layouts.app')

@section('title', 'Create New Announcement')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">Create New Announcement</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-lg shadow-md animate-fade-in-up">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-lg mx-auto animate-fade-in-up">
            <form action="{{ route('manager.announcements.store') }}" method="POST">
                @csrf

                <!-- Title -->
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Title</label>
                    <input type="text" name="title" id="title" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" value="{{ old('title') }}" required>
                    @error('title')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Body -->
                <div class="mb-4">
                    <label for="body" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Body</label>
                    <textarea name="body" id="body" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" required>{{ old('body') }}</textarea>
                    @error('body')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Start Date -->
                <div class="mb-4">
                    <label for="start_at" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Start Date</label>
                    <input type="datetime-local" name="start_at" id="start_at" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" value="{{ old('start_at') }}" required>
                    @error('start_at')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- End Date -->
                <div class="mb-4">
                    <label for="end_at" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">End Date (Optional)</label>
                    <input type="datetime-local" name="end_at" id="end_at" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" value="{{ old('end_at') }}">
                    @error('end_at')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Active -->
                <div class="mb-6">
                    <label for="is_active" class="flex items-center text-gray-700 dark:text-gray-300 font-medium">
                        <input type="checkbox" name="is_active" id="is_active" value="1" class="mr-2" {{ old('is_active', 1) ? 'checked' : '' }}>
                        Active
                    </label>
                    @error('is_active')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                    Submit
                </button>
            </form>
        </div>
    </div>
@endsection