<!-- resources/views/monitor/guests/show.blade.php -->
@extends('monitor.layout.app')

@section('title', 'Guest Message Details')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Message Details</h1>
    <div>
        <a href="{{ route('monitor.guests.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Message Content</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>From:</strong> {{ $guest->name }} ({{ $guest->email }})
                </div>

                <div class="mb-3">
                    <strong>Message:</strong>
                    <div class="mt-2 p-3 bg-light border rounded">
                        {{ $guest->message }}
                    </div>
                </div>

                @if($guest->phone)
                <div class="mb-3">
                    <strong>Phone:</strong> {{ $guest->phone }}
                </div>
                @endif

                @if($guest->subject)
                <div class="mb-3">
                    <strong>Subject:</strong> {{ $guest->subject }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Message Info</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Status:</strong><br>
                    <span class="badge bg-{{ $guest->is_published ? 'success' : 'secondary' }} me-1">
                        {{ $guest->is_published ? 'Published' : 'Unpublished' }}
                    </span>
                    <span class="badge bg-{{ $guest->is_read ? 'info' : 'warning' }}">
                        {{ $guest->is_read ? 'Read' : 'Unread' }}
                    </span>
                </div>

                <div class="mb-3">
                    <strong>Received:</strong><br>
                    {{ $guest->created_at->format('F j, Y g:i A') }}
                </div>

                <div class="mb-3">
                    <strong>Last Updated:</strong><br>
                    {{ $guest->updated_at->format('F j, Y g:i A') }}
                </div>

                @if($guest->ip_address)
                <div class="mb-3">
                    <strong>IP Address:</strong><br>
                    {{ $guest->ip_address }}
                </div>
                @endif

                @if($guest->user_agent)
                <div class="mb-3">
                    <strong>Browser Info:</strong><br>
                    <small class="text-muted">{{ Str::limit($guest->user_agent, 100) }}</small>
                </div>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Note</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    You are viewing this message in read-only mode. Contact an administrator to make changes.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection