@extends('layouts.admin')

@section('title', 'إدارة رسائل الزوار')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>إدارة رسائل الزوار</h1>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" onclick="toggleBulkActions()">
                        <i class="fas fa-tasks me-2"></i>إجراءات جماعية
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-download me-2"></i>تصدير
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="exportData('csv')">تصدير CSV</a></li>
                            <li><a class="dropdown-item" href="#" onclick="exportData('excel')">تصدير Excel</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $stats['total'] }}</h4>
                                    <p class="mb-0">إجمالي الرسائل</p>
                                </div>
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $stats['unread'] }}</h4>
                                    <p class="mb-0">غير مقروءة</p>
                                </div>
                                <i class="fas fa-envelope-open fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $stats['published'] ?? 0 }}</h4>
                                    <p class="mb-0">منشورة</p>
                                </div>
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $stats['unpublished'] ?? 0 }}</h4>
                                    <p class="mb-0">غير منشورة</p>
                                </div>
                                <i class="fas fa-eye-slash fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="card mb-4" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.guests.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <input type="text"
                                class="form-control"
                                name="search"
                                placeholder="البحث في الاسم، البريد، الرسالة..."
                                value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">جميع الحالات</option>
                                <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>غير مقروءة</option>
                                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>مقروءة</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="published" class="form-select">
                                <option value="">جميع حالات النشر</option>
                                <option value="published" {{ request('published') == 'published' ? 'selected' : '' }}>منشورة</option>
                                <option value="unpublished" {{ request('published') == 'unpublished' ? 'selected' : '' }}>غير منشورة</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>بحث
                            </button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('admin.guests.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bulk Actions Panel -->
            <div id="bulk-actions" class="card mb-4" style="display: none; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span id="selected-count">0</span> رسالة محددة
                        </div>
                        <div class="btn-group">
                            <button type="button" class="btn btn-success btn-sm" onclick="submitBulkAction('read')">
                                <i class="fas fa-check me-1"></i>وضع علامة مقروء
                            </button>
                            <button type="button" class="btn btn-info btn-sm" onclick="submitBulkAction('publish')">
                                <i class="fas fa-eye me-1"></i>نشر المحدد
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="submitBulkAction('unpublish')">
                                <i class="fas fa-eye-slash me-1"></i>إلغاء نشر المحدد
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="submitBulkAction('delete')">
                                <i class="fas fa-trash me-1"></i>حذف المحدد
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden Bulk Action Forms -->
            <form id="bulk-read-form" action="{{ route('admin.guests.bulkMarkAsRead') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <form id="bulk-publish-form" action="{{ route('admin.guests.bulkPublish') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <form id="bulk-unpublish-form" action="{{ route('admin.guests.bulkUnpublish') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <form id="bulk-delete-form" action="{{ route('admin.guests.bulkDelete') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <!-- Messages Table -->
            <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body p-0">
                    @if($guests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="padding: 15px;">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">الاسم</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">البريد الإلكتروني</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">البلد</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">الرسالة</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">التاريخ</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">الحالة</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($guests as $guest)
                                <tr style="border-bottom: 1px solid #f0f0f0; {{ !$guest->is_read ? 'background-color: #f8f9fa;' : '' }}">
                                    <td style="padding: 15px;">
                                        <input type="checkbox"
                                            name="guest_ids[]"
                                            value="{{ $guest->id }}"
                                            class="form-check-input guest-checkbox">
                                    </td>
                                    <td style="padding: 15px;">
                                        <div class="d-flex align-items-center">
                                            @if(!$guest->is_read)
                                            <span class="badge bg-warning me-2" style="font-size: 8px; padding: 2px 6px;">جديد</span>
                                            @endif
                                            <strong>{{ $guest->name }}</strong>
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <a href="mailto:{{ $guest->email }}" class="text-decoration-none">
                                            {{ $guest->email }}
                                        </a>
                                    </td>
                                    <td style="padding: 15px;">
                                        <span class="badge bg-info">{{ $guest->country }}</span>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div style="max-width: 300px;">
                                            {{ Str::limit($guest->comment, 100) }}
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <small class="text-muted">
                                            {{ $guest->created_at ? $guest->created_at->format('Y-m-d H:i') : $guest->datetime }}
                                        </small>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div class="d-flex flex-column gap-1">
                                            <!-- Read Status -->
                                            @if($guest->is_read)
                                            <span class="badge bg-success" style="font-size: 10px;">مقروء</span>
                                            @else
                                            <span class="badge bg-warning" style="font-size: 10px;">غير مقروء</span>
                                            @endif

                                            <!-- Publish Status -->
                                            @if($guest->is_published)
                                            <span class="badge bg-success" style="font-size: 10px;">منشور</span>
                                            @else
                                            <span class="badge bg-secondary" style="font-size: 10px;">غير منشور</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div class="btn-group-vertical" role="group">
                                            <!-- View Button -->


                                            <!-- Publish/Unpublish Toggle -->
                                            @if($guest->is_published)
                                            <button type="button"
                                                class="btn btn-outline-secondary btn-sm mb-1"
                                                onclick="unpublishGuest({{ $guest->id }})"
                                                title="إلغاء النشر">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                            @else
                                            <button type="button"
                                                class="btn btn-outline-success btn-sm mb-1"
                                                onclick="publishGuest({{ $guest->id }})"
                                                title="نشر">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @endif

                                            <!-- Delete Button -->
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="deleteGuest({{ $guest->id }})"
                                                title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Hidden Forms for Individual Actions -->
                                        <form id="delete-form-{{ $guest->id }}"
                                            action="{{ route('admin.guests.destroy', $guest) }}"
                                            method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <form id="read-form-{{ $guest->id }}"
                                            action="{{ route('admin.guests.markAsRead', $guest) }}"
                                            method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>

                                        <form id="unread-form-{{ $guest->id }}"
                                            action="{{ route('admin.guests.markAsUnread', $guest) }}"
                                            method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>

                                        <form id="publish-form-{{ $guest->id }}"
                                            action="{{ route('admin.guests.publish', $guest) }}"
                                            method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>

                                        <form id="unpublish-form-{{ $guest->id }}"
                                            action="{{ route('admin.guests.unpublish', $guest) }}"
                                            method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center p-3">
                        {{ $guests->appends(request()->query())->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد رسائل</p>
                        @if(request()->has('search') || request()->has('status') || request()->has('published'))
                        <a href="{{ route('admin.guests.index') }}" class="btn btn-outline-primary">عرض جميع الرسائل</a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Bulk actions functionality
    function toggleBulkActions() {
        const panel = document.getElementById('bulk-actions');
        panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
    }

    // Select all functionality
    document.getElementById('select-all')?.addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.guest-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Update selected count
    function updateSelectedCount() {
        const selected = document.querySelectorAll('.guest-checkbox:checked').length;
        document.getElementById('selected-count').textContent = selected;
    }

    // Individual checkbox change
    document.querySelectorAll('.guest-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Individual actions
    function deleteGuest(id) {
        if (confirm('هل أنت متأكد من حذف هذه الرسالة؟')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    function markAsRead(id) {
        document.getElementById('read-form-' + id).submit();
    }

    function markAsUnread(id) {
        document.getElementById('unread-form-' + id).submit();
    }

    function publishGuest(id) {
        if (confirm('هل تريد نشر هذه الرسالة؟')) {
            document.getElementById('publish-form-' + id).submit();
        }
    }

    function unpublishGuest(id) {
        if (confirm('هل تريد إلغاء نشر هذه الرسالة؟')) {
            document.getElementById('unpublish-form-' + id).submit();
        }
    }

    // Bulk actions with proper form submission
    function submitBulkAction(action) {
        const selected = document.querySelectorAll('.guest-checkbox:checked');
        if (selected.length === 0) {
            alert('يرجى تحديد رسالة واحدة على الأقل');
            return;
        }

        // Determine the message and form
        let message, form;
        if (action === 'read') {
            message = `هل تريد وضع علامة مقروء على ${selected.length} رسالة؟`;
            form = document.getElementById('bulk-read-form');
        } else if (action === 'publish') {
            message = `هل تريد نشر ${selected.length} رسالة؟`;
            form = document.getElementById('bulk-publish-form');
        } else if (action === 'unpublish') {
            message = `هل تريد إلغاء نشر ${selected.length} رسالة؟`;
            form = document.getElementById('bulk-unpublish-form');
        } else if (action === 'delete') {
            message = `هل أنت متأكد من حذف ${selected.length} رسالة؟ لا يمكن التراجع عن هذا الإجراء.`;
            form = document.getElementById('bulk-delete-form');
        }

        if (!confirm(message)) {
            return;
        }

        // Clear any existing hidden inputs
        const existingInputs = form.querySelectorAll('input[name="guest_ids[]"]');
        existingInputs.forEach(input => input.remove());

        // Add selected guest IDs as hidden inputs
        selected.forEach(checkbox => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'guest_ids[]';
            hiddenInput.value = checkbox.value;
            form.appendChild(hiddenInput);
        });

        // Submit the form
        form.submit();
    }

    // Export functionality (placeholder)
    function exportData(format) {
        alert(`سيتم تصدير البيانات بصيغة ${format} قريباً`);
    }
</script>

<style>
    .card {
        border-radius: 8px;
    }

    .btn {
        border-radius: 6px;
    }

    .badge {
        border-radius: 4px;
    }

    tr:hover {
        background-color: #f8f9fa !important;
    }

    .table th {
        border-bottom: 2px solid #dee2e6;
    }

    .btn-group-vertical .btn {
        border-radius: 4px !important;
        margin-bottom: 2px;
    }
</style>
@endsection