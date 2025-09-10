@extends('layouts.app')

@section('title', 'Create Project')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">Create Project</h1>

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
            <form method="POST" action="{{ route('manager.projects.store') }}">
                @csrf

                <!-- Code -->
                <div class="mb-4">
                    <label for="code" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Code (e.g., PRJ-001)</label>
                    <input type="text" name="code" id="code" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" value="{{ old('code') }}" required>
                    @error('code')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Title -->
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Title</label>
                    <input type="text" name="title" id="title" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" value="{{ old('title') }}" required>
                    @error('title')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Description</label>
                    <textarea name="description" id="description" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Architects -->
                <div class="mb-6">
                    <label for="architect_ids" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Assign Architects</label>
                    <select name="architect_ids[]" id="architect_ids" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" multiple required>
                        @foreach ($architects as $arch)
                            <option value="{{ $arch->id }}" {{ in_array($arch->id, old('architect_ids', [])) ? 'selected' : '' }}>{{ $arch->display_name }}</option>
                        @endforeach
                    </select>
                    @error('architect_ids')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                    Create
                </button>
            </form>
        </div>
    </div>
@endsection