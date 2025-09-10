@extends('layouts.app')

@section('title', 'Add Entry for Project')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">Add Entry for Project</h1>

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
            <form action="{{ route('entries.store') }}" method="POST">
                @csrf

                <!-- Project -->
                <div class="mb-4">
                    <label for="project_id" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Project</label>
                    <select name="project_id" id="project_id" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" required>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Type -->
                <div class="mb-4">
                    <label for="type" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Type</label>
                    <select name="type" id="type" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" required>
                        <option value="revenue" {{ old('type') == 'revenue' ? 'selected' : '' }}>Revenue</option>
                        <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                    @error('type')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Amount -->
                <div class="mb-4">
                    <label for="amount" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Amount</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" value="{{ old('amount') }}" required>
                    @error('amount')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Note -->
                <div class="mb-6">
                    <label for="note" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Note (Optional)</label>
                    <textarea name="note" id="note" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500">{{ old('note') }}</textarea>
                    @error('note')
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