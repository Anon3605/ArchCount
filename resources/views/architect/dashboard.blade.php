@extends('layouts.app')

@section('title', 'Architect Dashboard')

@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-8 animate-fade-in-down">Architect Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Projects Card -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg animate-fade-in-up">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Assigned Projects</h2>
                <div class="max-h-[60vh] overflow-y-auto scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                    @forelse($projects as $proj)
                        <div class="mb-4 p-2 border-b border-gray-200 dark:border-gray-700">
                            <a href="{{ route('entries.create') }}?project_id={{ $proj->id }}"
                               class="inline-block px-4 py-2 mb-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                                {{ $proj->title }}
                            </a>
                            <p class="text-gray-600 dark:text-gray-400">Revenue: {{ number_format($summaries[$proj->id]['revenue'] ?? 0, 2) }}</p>
                            <p class="text-gray-600 dark:text-gray-400">Expense: {{ number_format($summaries[$proj->id]['expense'] ?? 0, 2) }}</p>
                            <p class="text-gray-600 dark:text-gray-400">Net: {{ number_format($summaries[$proj->id]['net'] ?? 0, 2) }}</p>
                            <p class="text-gray-600 dark:text-gray-400">Manager: {{ $proj->manager->name ?? 'Unassigned' }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">No assigned projects.</p>
                    @endforelse
                </div>
            </div>

            <!-- Announcements Card -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg animate-fade-in-up animation-delay-200">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Announcements</h2>
                <div class="max-h-[60vh] overflow-y-auto scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                    @forelse($announcements as $ann)
                        <div class="mb-4 p-2 border-b border-gray-200 dark:border-gray-700">
                            <p class="text-gray-900 dark:text-gray-200"><strong>{{ $ann->title }}:</strong> {{ $ann->body }} (by {{ $ann->creator->name ?? 'Unknown' }})</p>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Start: {{ $ann->start_at }} | End: {{ $ann->end_at ?? 'No end date' }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">No active announcements.</p>
                    @endforelse
                </div>
            </div>

            <!-- Messages Card (Chatbox) -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg md:col-span-3 animate-fade-in-up animation-delay-400">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Messages</h2>
                <div class="flex flex-col md:flex-row">
                    <!-- Architect List -->
                    <div class="w-full md:w-1/4 border-r border-gray-200 dark:border-gray-700 pr-4 mb-4 md:mb-0">
                        <h3 class="text-lg font-medium text-gray-600 dark:text-gray-400 mb-2">Other Architects</h3>
                        <div class="max-h-[60vh] overflow-y-auto scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                            @forelse($architects as $architect)
                                <a href="{{ route('architect.dashboard', ['chat_with' => $architect->id]) }}"
                                   class="block p-2 mb-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded {{ request()->query('chat_with') == $architect->id ? 'bg-blue-100 dark:bg-blue-900' : '' }} transition-colors duration-300">
                                    {{ $architect->name }}
                                </a>
                            @empty
                                <p class="text-gray-500 dark:text-gray-400">No other architects available.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Chatbox -->
                    <div class="w-full md:w-3/4 pl-4">
                        @if($selectedArchitect)
                            <h3 class="text-lg font-medium text-gray-600 dark:text-gray-400 mb-2">Chat with {{ $selectedArchitect->name }}</h3>
                            <div class="chat-box h-96 overflow-y-auto p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 scrollbar-thin scrollbar-thumb-gray-400 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                                @forelse($messages as $message)
                                    <div class="mb-4 {{ $message->sender_id == Auth::id() ? 'text-right' : 'text-left' }}">
                                        <p class="inline-block p-2 rounded-lg {{ $message->sender_id == Auth::id() ? 'bg-blue-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200' }}">
                                            <strong>{{ $message->sender->name }}:</strong> {{ $message->body }}
                                            <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                                        </p>
                                    </div>
                                @empty
                                    <p class="text-gray-500 dark:text-gray-400">No messages yet.</p>
                                @endforelse
                            </div>
                            <form action="{{ route('architect.messages.store', ['user' => $selectedArchitect->id]) }}" method="POST" class="mt-4">
                                @csrf
                                <div class="flex">
                                    <textarea name="body" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-l-lg dark:bg-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500" required placeholder="Type your message..."></textarea>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 hover:shadow-lg transition-all duration-300">Send</button>
                                </div>
                                @error('body')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </form>
                        @else
                            <p class="text-gray-500 dark:text-gray-400">Select an architect to start chatting.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection