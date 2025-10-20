@extends('layouts.admin')

@section('title', 'عرض رسالة الزائر')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>عرض رسالة الزائر</h1>
                <div>
                    @if($guest->is_read)
                    <button type="button"
                        class="btn btn-outline-warning me-2"
                        onclick="markAsUnread({{ $guest->id }})">
                        <i class="fas fa-envelope me-2"></i>وضع علامة غير مقروء
                    </button>
                    @else
                    <button type="button"
                        class="btn btn-outline-success me-2"
                        onclick="markAsRead({{ $guest->id }})">
                        <i class="fas fa-check me-2"></i>وضع علامة مقروء
                    </button>
                    @endif

                    @if($guest->is_published)
                    <button type="button"
                        class="btn btn-outline-secondary me-2"
                        onclick="unpublishGuest({{ $guest->id }})">
                        <i class="fas fa-eye-slash me-2"></i>إلغاء النشر
                    </button>
                    @else
                    <button type="button"
                        class="btn btn-outline-success me-2"
                        onclick="publishGuest({{ $guest->id }})">
                        <i class="fas fa-eye me-2"></i>نشر الرسالة
                    </button>
                    @endif

                    <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>العودة للقائمة
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Message Content -->
                <div class="col-lg-8">
                    <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">محتوى الرسالة</h5>
                                <div class="d-flex gap-2">
                                    @if(!$guest->is_read)
                                    <span class="badge bg-warning">جديد</span>
                                    @else
                                    <span class="badge bg-success">مقروء</span>
                                    @endif

                                    @if($guest->is_published)
                                    <span class="badge bg-success">منشور</span>
                                    @else
                                    <span class="badge bg-secondary">غير منشور</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="message-content" style="font-size: 1.1rem; line-height: 1.8; color: #333;">
                                {{ $guest->comment }}
                            </div>

                            @if(strlen($guest->comment) > 500)
                            <div class="mt-3">
                                <small class="text-muted">عدد الأحرف: {{ strlen($guest->comment) }}</small>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Publishing Status and Actions -->
                    <div class="card mt-4" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                            <h6 class="mb-0">إدارة النشر</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">حالة النشر الحالية:</label>
                                        <div>
                                            @if($guest->is_published)
                                            <span class="badge bg-success fs-6">منشور - يظهر للزوار</span>
                                            @else
                                            <span class="badge bg-secondary fs-6">غير منشور - لا يظهر للزوار</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-grid gap-2">
                                        @if($guest->is_published)
                                        <button type="button"
                                            class="btn btn-warning"
                                            onclick="unpublishGuest({{ $guest->id }})">
                                            <i class="fas fa-eye-slash me-2"></i>إلغاء النشر
                                        </button>
                                        @else
                                        <button type="button"
                                            class="btn btn-success"
                                            onclick="publishGuest({{ $guest->id }})">
                                            <i class="fas fa-eye me-2"></i>نشر الرسالة
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if(!$guest->is_published)
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle me-2"></i>
                                هذه الرسالة غير منشورة حالياً ولا تظهر للزوار في صفحة كتاب الزوار. اضغط "نشر الرسالة" لجعلها مرئية للجمهور.
                            </div>
                            @else
                            <div class="alert alert-success mt-3">
                                <i class="fas fa-check-circle me-2"></i>
                                هذه الرسالة منشورة وتظهر للزوار في صفحة كتاب الزوار.
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card mt-4" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                            <h6 class="mb-0">إجراءات سريعة</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <a href="mailto:{{ $guest->email }}?subject=رد على رسالتك&body=مرحباً {{ $guest->name }}،%0A%0Aشكراً لتواصلكم معنا."
                                        class="btn btn-primary w-100">
                                        <i class="fas fa-reply me-2"></i>الرد عبر البريد الإلكتروني
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <button type="button"
                                        class="btn btn-outline-secondary w-100"
                                        onclick="copyToClipboard('{{ $guest->email }}')">
                                        <i class="fas fa-copy me-2"></i>نسخ البريد الإلكتروني
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sender Details -->
                <div class="col-lg-4">
                    <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                            <h6 class="mb-0">معلومات المرسل</h6>
                        </div>
                        <div class="card-body">
                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label text-muted">الاسم:</label>
                                <div class="fw-bold">{{ $guest->name }}</div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label text-muted">البريد الإلكتروني:</label>
                                <div>
                                    <a href="mailto:{{ $guest->email }}" class="text-decoration-none">
                                        {{ $guest->email }}
                                    </a>
                                </div>
                            </div>

                            <!-- Country -->
                            <div class="mb-3">
                                <label class="form-label text-muted">البلد:</label>
                                <div>
                                    <span class="badge bg-info fs-6">{{ $guest->country }}</span>
                                </div>
                            </div>

                            <!-- Date -->
                            <div class="mb-3">
                                <label class="form-label text-muted">تاريخ الإرسال:</label>
                                <div>
                                    {{ $guest->created_at ? $guest->created_at->format('Y-m-d H:i:s') : $guest->datetime }}
                                </div>
                                @if($guest->created_at)
                                <small class="text-muted">
                                    {{ $guest->created_at->diffForHumans() }}
                                </small>
                                @endif
                            </div>

                            <!-- Read Status -->
                            <div class="mb-3">
                                <label class="form-label text-muted">حالة القراءة:</label>
                                <div>
                                    @if($guest->is_read)
                                    <span class="badge bg-success">مقروء</span>
                                    @else
                                    <span class="badge bg-warning">غير مقروء</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Publish Status -->
                            <div class="mb-4">
                                <label class="form-label text-muted">حالة النشر:</label>
                                <div>
                                    @if($guest->is_published)
                                    <span class="badge bg-success">منشور</span>
                                    @else
                                    <span class="badge bg-secondary">غير منشور</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-grid gap-2">
                                @if($guest->is_read)
                                <button type="button"
                                    class="btn btn-outline-warning"
                                    onclick="markAsUnread({{ $guest->id }})">
                                    <i class="fas fa-envelope me-2"></i>وضع علامة غير مقروء
                                </button>
                                @else
                                <button type="button"
                                    class="btn btn-outline-success"
                                    onclick="markAsRead({{ $guest->id }})">
                                    <i class="fas fa-check me-2"></i>وضع علامة مقروء
                                </button>
                                @endif

                                @if($guest->is_published)
                                <button type="button"
                                    class="btn btn-outline-warning"
                                    onclick="unpublishGuest({{ $guest->id }})">
                                    <i class="fas fa-eye-slash me-2"></i>إلغاء النشر
                                </button>
                                @else
                                <button type="button"
                                    class="btn btn-outline-success"
                                    onclick="publishGuest({{ $guest->id }})">
                                    <i class="fas fa-eye me-2"></i>نشر الرسالة
                                </button>
                                @endif

                                <button type="button"
                                    class="btn btn-outline-danger"
                                    onclick="deleteGuest({{ $guest->id }})">
                                    <i class="fas fa-trash me-2"></i>حذف الرسالة
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="card mt-4" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                            <h6 class="mb-0">التنقل</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @php
                                $previousGuest = \App\Models\Guest::where('id', '<', $guest->id)->orderBy('id', 'desc')->first();
                                    $nextGuest = \App\Models\Guest::where('id', '>', $guest->id)->orderBy('id', 'asc')->first();
                                    @endphp

                                    @if($previousGuest)
                                    <a href="{{ route('admin.guests.show', $previousGuest) }}"
                                        class="btn btn-outline-primary">
                                        <i class="fas fa-chevron-right me-2"></i>الرسالة السابقة
                                    </a>
                                    @endif

                                    @if($nextGuest)
                                    <a href="{{ route('admin.guests.show', $nextGuest) }}"
                                        class="btn btn-outline-primary">
                                        <i class="fas fa-chevron-left me-2"></i>الرسالة التالية
                                    </a>
                                    @endif

                                    <a href="{{ route('admin.guests.index') }}"
                                        class="btn btn-secondary">
                                        <i class="fas fa-list me-2"></i>جميع الرسائل
                                    </a>
                            </div>
                        </div>
                    </div>

                    <!-- Message Stats -->
                    <div class="card mt-4" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                            <h6 class="mb-0">إحصائيات الرسالة</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h5 class="mb-1">{{ strlen($guest->comment) }}</h5>
                                        <small class="text-muted">حرف</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h5 class="mb-1">{{ str_word_count($guest->comment) }}</h5>
                                    <small class="text-muted">كلمة</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Forms -->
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

<script>
    function deleteGuest(id) {
        if (confirm('هل أنت متأكد من حذف هذه الرسالة؟ لا يمكن التراجع عن هذا الإجراء.')) {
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
        if (confirm('هل تريد نشر هذه الرسالة؟ ستصبح مرئية للزوار في صفحة كتاب الزوار.')) {
            document.getElementById('publish-form-' + id).submit();
        }
    }

    function unpublishGuest(id) {
        if (confirm('هل تريد إلغاء نشر هذه الرسالة؟ ستختفي من صفحة كتاب الزوار.')) {
            document.getElementById('unpublish-form-' + id).submit();
        }
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('تم نسخ البريد الإلكتروني إلى الحافظة');
        }, function(err) {
            console.error('فشل في النسخ: ', err);
        });
    }
</script>

<style>
    .card {
        border-radius: 8px;
    }

    .form-label {
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }

    .badge {
        padding: 8px 12px;
    }

    .btn {
        border-radius: 6px;
    }

    .message-content {
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .alert {
        border-radius: 8px;
    }
</style>
@endsection