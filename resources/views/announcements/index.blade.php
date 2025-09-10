@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1>Announcements</h1>
        @forelse ($announcements as $announcement)
            <div class="card mb-2">
                <div class="card-body">
                    <h5 class="card-title">{{ $announcement->title }}</h5>
                    <p class="card-text">{{ $announcement->body }}</p>
                    <p class="card-text">Created by: {{ $announcement->creator->name ?? 'Unknown Manager' }}</p>
                    <p class="card-text">Start: {{ $announcement->start_at }} | End: {{ $announcement->end_at ?? 'No end date' }}</p>
                    <p class="card-text">Active: {{ $announcement->is_active ? 'Yes' : 'No' }}</p>
                </div>
            </div>
        @empty
            <p>No active announcements.</p>
        @endforelse
    </div>
@endsection