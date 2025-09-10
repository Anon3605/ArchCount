@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1>Messages</h1>
        <h2>Other Architects</h2>
        @forelse ($architects as $architect)
            <a href="{{ route('architect.messages.show', $architect) }}" class="btn btn-primary mb-2">{{ $architect->name }}</a>
        @empty
            <p>No other architects available.</p>
        @endforelse
    </div>
@endsection