<!-- resources/views/monitor/guests/index.blade.php -->
@extends('monitor.layout.app')

@section('title', 'Guest Messages')

@push('styles')
<style>
    .stats-card {
        transition: transform 0.2s;
    }

    .stats-card:hover {
        transform: translateY(-2px);
    }

    .message-preview {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .bulk-actions {
        display: none;
    }

    .bulk-actions.show {
        display: block;
    }

    .country-flag {
        width: 20px;
        height: 15px;
        margin-right: 5px;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-comments me-2"></i>Guest Messages
        <small class="text-muted">({{ number_format($stats['total']) }} total)</small>
    </h1>
    <div class="btn-toolbar">
        <div class="btn-group me-2">
            <a href="{{ route('monitor.guests.moderation') }}" class="btn btn-warning">
                <i class="fas fa-gavel me-1"></i>Moderation
                @if($stats['pending_approval'] > 0)
                <span class="badge bg-danger ms-1">{{ $stats['pending_approval'] }}</span>
                @endif
            </a>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download me-1"></i>Export
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('monitor.guests.export', ['format' => 'csv'] + request()->query()) }}">
                        <i class="fas fa-file-csv me-2"></i>CSV
                    </a></li>
                <li><a class="dropdown-item" href="{{ route('monitor.guests.export', ['format' => 'json'] + request()->query()) }}">
                        <i class="fas fa-file-code me-2"></i>JSON
                    </a></li>
                <li><a class="dropdown-item" href="{{ route('monitor.guests.export', ['format' => 'xlsx'] + request()->query()) }}">
                        <i class="fas fa-file-excel me-2"></i>Excel
                    </a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-0">Total Messages</h6>
                        <h3 class="mb-0">{{ number_format($stats['total']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-comments fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-0">Unread</h6>
                        <h3 class="mb-0">{{ number_format($stats['unread']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-envelope fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-0">Published</h6>
                        <h3 class="mb-0">{{ number_format($stats['published']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-0">This Month</h6>
                        <h3 class="mb-0">{{ number_format($stats['this_month']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0">
            <i class="fas fa-filter me-2"></i>Advanced Filters
            <button class="btn btn-sm btn-outline-secondary float-end" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse">
                <i class="fas fa-chevron-down"></i>
            </button>
        </h6>
    </div>
    <div class="collapse {{ request()->hasAny(['search', 'status', 'published', 'date_from', 'date_to', 'country']) ? 'show' : '' }}" id="filtersCollapse">
        <div class="card-body">
            <form method="GET" action="{{ route('monitor.guests.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" class="form-control" name="search"
                            placeholder="Name, email, message, country..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Read Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
                            <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Published Status</label>
                        <select name="published" class="form-select">
                            <option value="">All Messages</option>
                            <option value="published" {{ request('published') === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="unpublished" {{ request('published') === 'unpublished' ? 'selected' : '' }}>Unpublished</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Country</label>
                        <select name="country" class="form-select">
                            <option value="">All Countries</option>
                            @foreach($stats['top_countries'] as $country)
                            <option value="{{ $country->country }}" {{ request('country') === $country->country ? 'selected' : '' }}>
                                {{ $country->country }} ({{ $country->count }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date Range</label>
                        <div class="input-group">
                            <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}" placeholder="From">
                            <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}" placeholder="To">
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>Apply Filters
                        </button>
                        <a href="{{ route('monitor.guests.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Clear All
                        </a>
                        <span class="ms-3 text-muted">
                            Showing {{ $guests->firstItem() ?? 0 }} to {{ $guests->lastItem() ?? 0 }} of {{ $guests->total() }} results
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Actions -->
<div class="card mb-3 bulk-actions" id="bulkActions">
    <div class="card-body bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <strong>Bulk Actions:</strong>
                <span id="selectedCount">0</span> messages selected
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-success" onclick="bulkAction('markAsRead')">
                    <i class="fas fa-check me-1"></i>Mark as Read
                </button>
                <button type="button" class="btn btn-sm btn-primary" onclick="bulkAction('publish')">
                    <i class="fas fa-eye me-1"></i>Publish
                </button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="bulkAction('unpublish')">
                    <i class="fas fa-eye-slash me-1"></i>Unpublish
                </button>
                <button type="button" class="btn btn-sm btn-danger" onclick="bulkAction('delete')"
                    data-bs-toggle="modal" data-bs-target="#bulkDeleteModal">
                    <i class="fas fa-trash me-1"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Main Table -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Messages List</h6>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="selectAll">
                <label class="form-check-label" for="selectAll">
                    Select All
                </label>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="40"></th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message Preview</th>
                    <th>Country</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guests as $guest)
                <tr class="{{ !$guest->view ? 'table-warning' : '' }}">
                    <td>
                        <input type="checkbox" class="form-check-input guest-checkbox" value="{{ $guest->id }}">
                    </td>
                    <td>
                        <strong>{{ $guest->name }}</strong>
                        @if(!$guest->view)
                        <span class="badge bg-warning text-dark ms-1">New</span>
                        @endif
                    </td>
                    <td>
                        <a href="mailto:{{ $guest->email }}" class="text-decoration-none">
                            {{ $guest->email }}
                        </a>
                    </td>
                    <td>
                        <div class="message-preview" title="{{ $guest->comment }}">
                            {{ Str::limit($guest->comment, 80) }}
                        </div>
                        <small class="text-muted">{{ strlen($guest->comment) }} characters</small>
                    </td>
                    <td>
                        @if($guest->country)
                        <span class="badge bg-light text-dark">
                            {{ $guest->country }}
                        </span>
                        @else
                        <span class="text-muted">Unknown</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="badge bg-{{ $guest->published ? 'success' : 'secondary' }} mb-1">
                                {{ $guest->published ? 'Published' : 'Unpublished' }}
                            </span>
                            <span class="badge bg-{{ $guest->view ? 'info' : 'warning' }}">
                                {{ $guest->view ? 'Read' : 'Unread' }}
                            </span>
                        </div>
                    </td>
                    <td>
                        <div>{{ \Carbon\Carbon::parse($guest->datetime)->format('M d, Y') }}</div>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($guest->datetime)->format('H:i') }}</small>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('monitor.guests.show', $guest) }}"
                                class="btn btn-outline-primary" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split"
                                    data-bs-toggle="dropdown">
                                    <span class="visually-hidden">Toggle Dropdown</span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <form method="POST" action="{{ route('monitor.guests.markAsRead', $guest) }}" class="d-inline">
                                            @csrf
                                            <button class="dropdown-item" type="submit">
                                                <i class="fas fa-check me-2"></i>Mark as {{ $guest->view ? 'Un' : '' }}read
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ $guest->published ? route('monitor.guests.unpublish', $guest) : route('monitor.guests.publish', $guest) }}" class="d-inline">
                                            @csrf
                                            <button class="dropdown-item" type="submit">
                                                <i class="fas fa-{{ $guest->published ? 'eye-slash' : 'eye' }} me-2"></i>
                                                {{ $guest->published ? 'Unpublish' : 'Publish' }}
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('monitor.guests.destroy', $guest) }}"
                                            class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf @method('DELETE')
                                            <button class="dropdown-item text-danger" type="submit">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <h5>No guest messages found</h5>
                            <p>Try adjusting your filters or check back later for new messages.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($guests->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $guests->firstItem() }} to {{ $guests->lastItem() }} of {{ number_format($guests->total()) }} results
            </div>
            {{ $guests->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>

<!-- Bulk Delete Confirmation Modal -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Bulk Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <span id="deleteCount">0</span> selected messages?</p>
                <p class="text-danger"><strong>This action cannot be undone.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmBulkDelete()">Delete Messages</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden forms for bulk actions -->
<form id="bulkForm" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="guest_ids" id="bulkGuestIds">
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.guest-checkbox');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');

        // Select all functionality
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });

        // Individual checkbox change
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateBulkActions();

                // Update select all checkbox
                const checkedBoxes = document.querySelectorAll('.guest-checkbox:checked');
                selectAll.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < checkboxes.length;
                selectAll.checked = checkedBoxes.length === checkboxes.length;
            });
        });

        function updateBulkActions() {
            const checkedBoxes = document.querySelectorAll('.guest-checkbox:checked');

            if (checkedBoxes.length > 0) {
                bulkActions.classList.add('show');
                selectedCount.textContent = checkedBoxes.length;
            } else {
                bulkActions.classList.remove('show');
            }
        }

        // Auto-submit filters on change (optional)
        const filterSelects = document.querySelectorAll('#filtersCollapse select');
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                if (this.value !== '') {
                    document.getElementById('filterForm').submit();
                }
            });
        });
    });

    function getSelectedIds() {
        const checkedBoxes = document.querySelectorAll('.guest-checkbox:checked');
        return Array.from(checkedBoxes).map(cb => cb.value);
    }

    function bulkAction(action) {
        const selectedIds = getSelectedIds();

        if (selectedIds.length === 0) {
            alert('Please select at least one message.');
            return;
        }

        const form = document.getElementById('bulkForm');
        document.getElementById('bulkGuestIds').value = selectedIds.join(',');

        let actionUrl = '';
        switch (action) {
            case 'markAsRead':
                actionUrl = '{{ route("monitor.guests.bulk.mark-read") }}';
                break;
            case 'publish':
                actionUrl = '{{ route("monitor.guests.bulk.publish") }}';
                break;
            case 'unpublish':
                actionUrl = '{{ route("monitor.guests.bulk.unpublish") }}';
                break;
            case 'delete':
                document.getElementById('deleteCount').textContent = selectedIds.length;
                return; // Will be handled by modal
        }

        if (actionUrl) {
            form.action = actionUrl;
            form.submit();
        }
    }

    function confirmBulkDelete() {
        const selectedIds = getSelectedIds();
        const form = document.getElementById('bulkForm');
        document.getElementById('bulkGuestIds').value = selectedIds.join(',');
        form.action = '{{ route("monitor.guests.bulk.delete") }}';
        form.submit();
    }
</script>
@endpush