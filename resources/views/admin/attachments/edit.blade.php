@extends('layouts.admin')

@section('title', 'تعديل المرفق')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Edit Attachment</h1>
                <a href="{{ route('admin.attachments.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>

            <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body p-4">
                    <form action="{{ route('admin.attachments.update', $attachment) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Type Selection -->
                        <div class="mb-4">
                            <label for="type" class="form-label">Select Type</label>
                            <select class="form-select @error('type') is-invalid @enderror"
                                id="type"
                                name="type"
                                required
                                onchange="updateFileInput()">
                                <option value="">Select Type</option>
                                <option value="image" {{ old('type', $attachment->type) == 'image' ? 'selected' : '' }}>Image</option>
                                <option value="video" {{ old('type', $attachment->type) == 'video' ? 'selected' : '' }}>Video</option>
                            </select>
                            @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label">Enter Title</label>
                            <input type="text"
                                class="form-control @error('title') is-invalid @enderror"
                                id="title"
                                name="title"
                                value="{{ old('title', $attachment->title) }}"
                                placeholder="Title"
                                required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Enter Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="Description">{{ old('description', $attachment->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current File Display -->
                        @if($attachment->file_path)
                        <div class="mb-4">
                            <label class="form-label">الملف الحالي</label>
                            <div class="current-file p-3 bg-light rounded">
                                @if($attachment->type === 'image')
                                <div class="d-flex align-items-center">
                                    <img src="{{ Storage::url($attachment->file_path) }}"
                                        alt="{{ $attachment->title }}"
                                        class="me-3"
                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px;">
                                    <div>
                                        <strong>{{ basename($attachment->file_path) }}</strong><br>
                                        <small class="text-muted">{{ $attachment->formatted_file_size }}</small>
                                    </div>
                                    <a href="{{ Storage::url($attachment->file_path) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-primary ms-auto">
                                        <i class="fas fa-eye me-1"></i>عرض
                                    </a>
                                </div>
                                @else
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-video me-3 text-primary" style="font-size: 2rem;"></i>
                                    <div>
                                        <strong>{{ basename($attachment->file_path) }}</strong><br>
                                        <small class="text-muted">{{ $attachment->formatted_file_size }}</small>
                                    </div>
                                    <a href="{{ Storage::url($attachment->file_path) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-primary ms-auto">
                                        <i class="fas fa-play me-1"></i>تشغيل
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- File Upload -->
                        <div class="mb-4">
                            <label for="file" class="form-label">
                                تغيير الملف
                                @if($attachment->file_path)
                                <small class="text-muted">(اختياري - اتركه فارغاً للاحتفاظ بالملف الحالي)</small>
                                @endif
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-paperclip"></i>
                                </span>
                                <input type="file"
                                    class="form-control @error('file') is-invalid @enderror"
                                    id="file"
                                    name="file">
                            </div>
                            <div class="form-text" id="file-info">File input (0 B)</div>
                            <small class="text-muted" id="file-help"></small>
                            @error('file')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Preview -->
                        <div id="file-preview" class="mb-4" style="display: none;">
                            <label class="form-label">معاينة الملف الجديد:</label>
                            <div class="border rounded p-3 bg-light">
                                <div id="preview-content"></div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <div>
                                <!-- Delete Button -->
                                <button type="button"
                                    class="btn btn-danger"
                                    onclick="deleteAttachment({{ $attachment->id }})">
                                    <i class="fas fa-trash me-2"></i>حذف المرفق
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('admin.attachments.index') }}" class="btn btn-secondary me-2">
                                    إلغاء
                                </a>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save me-2"></i>تحديث
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Hidden Delete Form -->
                    <form id="delete-form-{{ $attachment->id }}"
                        action="{{ route('admin.attachments.destroy', $attachment) }}"
                        method="POST"
                        style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFileInput() {
        const typeSelect = document.getElementById('type');
        const fileInput = document.getElementById('file');
        const fileHelp = document.getElementById('file-help');

        if (typeSelect.value === 'image') {
            fileInput.setAttribute('accept', '.jpeg,.jpg,.png,.gif,.webp');
            fileHelp.textContent = 'الملفات المسموحة: JPEG, PNG, JPG, GIF, WEBP (حد أقصى: 10MB)';
        } else if (typeSelect.value === 'video') {
            fileInput.setAttribute('accept', '.mp4,.avi,.mov,.wmv,.flv,.webm');
            fileHelp.textContent = 'الملفات المسموحة: MP4, AVI, MOV, WMV, FLV, WEBM (حد أقصى: 50MB)';
        } else {
            fileInput.removeAttribute('accept');
            fileHelp.textContent = '';
        }
    }

    // Initialize file input based on current type
    document.addEventListener('DOMContentLoaded', function() {
        updateFileInput();
    });

    // File input preview and size display
    document.getElementById('file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const fileInfo = document.getElementById('file-info');
        const preview = document.getElementById('file-preview');
        const previewContent = document.getElementById('preview-content');

        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            fileInfo.textContent = `File input (${fileSize} MB)`;

            // Show preview
            preview.style.display = 'block';

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContent.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" 
                             style="max-width: 300px; max-height: 200px;" 
                             class="img-thumbnail">
                    `;
                };
                reader.readAsDataURL(file);
            } else if (file.type.startsWith('video/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContent.innerHTML = `
                        <video controls style="max-width: 300px; max-height: 200px;">
                            <source src="${e.target.result}" type="${file.type}">
                            المتصفح لا يدعم عرض الفيديو
                        </video>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                previewContent.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file fa-2x me-3 text-muted"></i>
                        <div>
                            <strong>${file.name}</strong><br>
                            <small class="text-muted">${fileSize} MB</small>
                        </div>
                    </div>
                `;
            }
        } else {
            fileInfo.textContent = 'File input (0 B)';
            preview.style.display = 'none';
        }
    });

    // Delete confirmation
    function deleteAttachment(id) {
        if (confirm('هل أنت متأكد من حذف هذا المرفق؟ لا يمكن التراجع عن هذا الإجراء.')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = ['type', 'title'];
        let isValid = true;

        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('يرجى ملء جميع الحقول المطلوبة');
        }
    });
</script>

<style>
    .card {
        border-radius: 8px;
    }

    .form-label {
        font-weight: 500;
        color: #333;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 10px 12px;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        border-radius: 6px;
        padding: 10px 20px;
        font-weight: 500;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .btn-secondary,
    .btn-danger {
        border-radius: 6px;
        padding: 8px 16px;
    }

    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #ddd;
        color: #666;
    }

    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    .current-file {
        border: 1px solid #e9ecef;
    }
</style>
@endsection