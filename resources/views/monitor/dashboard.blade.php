<!-- resources/views/monitor/dashboard.blade.php -->
@extends('monitor.layout.app')

@section('title', 'Monitor Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_guests'] }}</h4>
                        <small>Total Messages</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-envelope fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['published_guests'] }}</h4>
                        <small>Published</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['unread_guests'] }}</h4>
                        <small>Unread</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['today_guests'] }}</h4>
                        <small>Today</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-day fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Quick Stats</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>This Week</span>
                        <span class="badge bg-primary">{{ $stats['this_week_guests'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>This Month</span>
                        <span class="badge bg-info">{{ $stats['this_month_guests'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Read Messages</span>
                        <span class="badge bg-success">{{ $stats['read_guests'] }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('monitor.guests.index') }}" class="btn btn-primary">
                        <i class="fas fa-users me-2"></i>View All Messages
                    </a>
                    <a href="{{ route('monitor.guests.index', ['status' => 'unread']) }}" class="btn btn-warning">
                        <i class="fas fa-envelope me-2"></i>View Unread Messages
                    </a>
                    <a href="{{ route('monitor.guests.export') }}" class="btn btn-success">
                        <i class="fas fa-download me-2"></i>Export Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection