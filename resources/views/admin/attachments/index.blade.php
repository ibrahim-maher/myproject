@extends('layouts.admin')

@section('title', 'إدارة المرفقات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>إدارة المرفقات</h1>
                <a href="{{ route('admin.attachments.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>ADD
                </a>
            </div>

            <!-- Tabs -->
            <div class="mb-4">
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="attachment-tabs" id="images-tab" autocomplete="off" {{ request('type') != 'video' ? 'checked' : '' }}>
                    <label class="btn btn-outline-info" for="images-tab" onclick="filterAttachments('image')">IMAGES</label>

                    <input type="radio" class="btn-check" name="attachment-tabs" id="videos-tab" autocomplete="off" {{ request('type') == 'video' ? 'checked' : '' }}>
                    <label class="btn btn-outline-secondary" for="videos-tab" onclick="filterAttachments('video')">VIDEOS</label>
                </div>
            </div>

            <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body p-0">
                    @if($attachments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">type</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">title</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">description</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">file</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attachments as $attachment)
                                <tr style="border-bottom: 1px solid #f0f0f0;">
                                    <td style="padding: 15px;">
                                        @if($attachment->type === 'image')
                                        <span class="badge bg-primary">صورة</span>
                                        @else
                                        <span class="badge bg-info">فيديو</span>
                                        @endif
                                    </td>
                                    <td style="padding: 15px;">
                                        <strong>{{ $attachment->title }}</strong>
                                    </td>
                                    <td style="padding: 15px;">
                                        {{ Str::limit($attachment->description, 50) }}
                                    </td>
                                    <td style="padding: 15px;">
                                        <div class="d-flex align-items-center">
                                            @if($attachment->type === 'image' && $attachment->file_path)
                                            <img src="{{ Storage::url($attachment->file_path) }}"
                                                alt="{{ $attachment->title }}"
                                                class="me-2"
                                                style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            @else
                                            <i class="fas fa-video me-2 text-muted" style="font-size: 20px;"></i>
                                            @endif
                                            <div>
                                                <small class="text-muted d-block">{{ basename($attachment->file_path) }}</small>
                                                <small class="text-muted">{{ $attachment->formatted_file_size }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.attachments.show', $attachment) }}"
                                                class="btn btn-outline-info btn-sm"
                                                style="border-radius: 4px; margin-right: 5px;"
                                                title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.attachments.edit', $attachment) }}"
                                                class="btn btn-outline-warning btn-sm"
                                                style="border-radius: 4px; margin-right: 5px;"
                                                title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-outline-danger btn-sm"
                                                style="border-radius: 4px;"
                                                onclick="deleteAttachment({{ $attachment->id }})"
                                                title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $attachment->id }}"
                                            action="{{ route('admin.attachments.destroy', $attachment) }}"
                                            method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center p-3">
                        {{ $attachments->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-file fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد مرفقات</p>
                        <a href="{{ route('admin.attachments.create') }}" class="btn btn-success">إضافة أول مرفق</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function filterAttachments(type) {
        window.location.href = '{{ route("admin.attachments.index") }}?type=' + type;
    }

    function deleteAttachment(id) {
        if (confirm('هل أنت متأكد من حذف هذا المرفق؟')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection