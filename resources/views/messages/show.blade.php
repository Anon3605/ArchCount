@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1>Chat with {{ $user->name }}</h1>
        <div class="chat-box">
            @forelse ($messages as $message)
                <p><strong>{{ $message->sender->name }}:</strong> {{ $message->body }} ({{ $message->created_at }})</p>
            @empty
                <p>No messages yet.</p>
            @endforelse
        </div>
        <form action="{{ route('architect.messages.store', ['user' => $selectedArchitect->id]) }}" method="POST">
            @csrf
            <div class="mb-3">
                <textarea name="body" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send</button>
        </form>
    </div>
@endsection