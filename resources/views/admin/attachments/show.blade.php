@extends('layouts.admin')

@section('title', 'عرض المرفق')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>عرض المرفق</h1>
                <div>
                    <a href="{{ route('admin.attachments.edit', $attachment) }}" class="btn btn-warning me-2">
                        <i class="fas fa-edit me-2"></i>تعديل
                    </a>
                    <a href="{{ route('admin.attachments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>العودة
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- File Display -->
                <div class="col-lg-8">
                    <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-body">
                            @if($attachment->type === 'image')
                            <div class="text-center">
                                <img src="{{ Storage::url($attachment->file_path) }}"
                                    alt="{{ $attachment->title }}"
                                    class="img-fluid rounded"
                                    style="max-height: 600px; width: auto;">
                            </div>
                            @else
                            <div class="text-center">
                                <video controls class="w-100" style="max-height: 600px;">
                                    <source src="{{ Storage::url($attachment->file_path) }}" type="video/{{ $attachment->file_type }}">
                                    المتصفح لا يدعم عرض الفيديو
                                </video>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Details -->
                <div class="col-lg-4">
                    <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                            <h5 class="mb-0">تفاصيل المرفق</h5>
                        </div>
                        <div class="card-body">
                            <!-- Type -->
                            <div class="mb-3">
                                <label class="form-label text-muted">النوع:</label>
                                <div>
                                    @if($attachment->type === 'image')
                                    <span class="badge bg-primary fs-6">صورة</span>
                                    @else
                                    <span class="badge bg-info fs-6">فيديو</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Title -->
                            <div class="mb-3">
                                <label class="form-label text-muted">العنوان:</label>
                                <div class="fw-bold">{{ $attachment->title }}</div>
                            </div>

                            <!-- Description -->
                            @if($attachment->description)
                            <div class="mb-3">
                                <label class="form-label text-muted">الوصف:</label>
                                <div>{{ $attachment->description }}</div>
                            </div>
                            @endif

                            <!-- File Info -->
                            <div class="mb-3">
                                <label class="form-label text-muted">اسم الملف:</label>
                                <div>{{ basename($attachment->file_path) }}</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted">حجم الملف:</label>
                                <div>{{ $attachment->formatted_file_size }}</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted">نوع الملف:</label>
                                <div class="text-uppercase">{{ $attachment->file_type }}</div>
                            </div>

                            <!-- Dates -->
                            <div class="mb-3">
                                <label class="form-label text-muted">تاريخ الإضافة:</label>
                                <div>{{ $attachment->created_at->format('Y-m-d H:i') }}</div>
                            </div>

                            @if($attachment->updated_at != $attachment->created_at)
                            <div class="mb-3">
                                <label class="form-label text-muted">تاريخ التحديث:</label>
                                <div>{{ $attachment->updated_at->format('Y-m-d H:i') }}</div>
                            </div>
                            @endif

                            <!-- Actions -->
                            <div class="d-grid gap-2">
                                <a href="{{ Storage::url($attachment->file_path) }}"
                                    download="{{ $attachment->title }}.{{ $attachment->file_type }}"
                                    class="btn btn-outline-success">
                                    <i class="fas fa-download me-2"></i>تحميل الملف
                                </a>

                                <a href="{{ Storage::url($attachment->file_path) }}"
                                    target="_blank"
                                    class="btn btn-outline-primary">
                                    <i class="fas fa-external-link-alt me-2"></i>فتح في تبويب جديد
                                </a>

                                <button type="button"
                                    class="btn btn-outline-danger"
                                    onclick="deleteAttachment({{ $attachment->id }})">
                                    <i class="fas fa-trash me-2"></i>حذف المرفق
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="delete-form-{{ $attachment->id }}"
    action="{{ route('admin.attachments.destroy', $attachment) }}"
    method="POST"
    style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
    function deleteAttachment(id) {
        if (confirm('هل أنت متأكد من حذف هذا المرفق؟ لا يمكن التراجع عن هذا الإجراء.')) {
            document.getElementById('delete-form-' + id).submit();
        }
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
</style>
@endsection