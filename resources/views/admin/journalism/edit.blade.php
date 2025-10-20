@extends('layouts.admin')

@section('title', 'تعديل المقال الصحفي')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>تعديل المقال الصحفي</h1>
                <a href="{{ route('admin.journalism.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>العودة للقائمة
                </a>
            </div>

            <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body">
                    <form action="{{ route('admin.journalism.update', $journalism) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Newspaper Name -->
                        <div class="mb-3">
                            <label for="newspaper" class="form-label">Enter newspaper Name</label>
                            <input type="text"
                                class="form-control @error('newspaper') is-invalid @enderror"
                                id="newspaper"
                                name="newspaper"
                                placeholder="name"
                                value="{{ old('newspaper', $journalism->newspaper) }}"
                                required>
                            @error('newspaper')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current File Display -->
                        @if($journalism->file_path)
                        <div class="mb-3">
                            <label class="form-label">الملف الحالي</label>
                            <div class="current-file p-3 bg-light rounded">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file me-2 text-primary"></i>
                                    <span class="text-muted">{{ basename($journalism->file_path) }}</span>
                                    <a href="{{ Storage::url($journalism->file_path) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-primary ms-auto">
                                        <i class="fas fa-eye me-1"></i>عرض
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- File Upload -->
                        <div class="mb-3">
                            <label for="file" class="form-label">
                                تغيير الملف
                                @if($journalism->file_path)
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
                                    name="file"
                                    accept=".jpeg,.jpg,.png,.gif,.pdf">
                            </div>
                            <div class="form-text">File input (0 B)</div>
                            <small class="text-muted">الملفات المسموحة: JPEG, PNG, JPG, GIF, PDF (حد أقصى: 5MB)</small>
                            @error('file')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Type Selection -->
                        <div class="mb-3">
                            <label for="type" class="form-label">Select</label>
                            <select class="form-select @error('is_local') is-invalid @enderror"
                                id="type"
                                name="is_local">
                                <option value="" disabled>Select</option>
                                <option value="0" {{ old('is_local', $journalism->is_local ? '1' : '0') === '0' ? 'selected' : '' }}>
                                    الصحافة العربية
                                </option>
                                <option value="1" {{ old('is_local', $journalism->is_local ? '1' : '0') === '1' ? 'selected' : '' }}>
                                    الصحافة المحلية
                                </option>
                            </select>
                            @error('is_local')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Enter Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="Description"
                                required>{{ old('description', $journalism->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div class="mb-4">
                            <label for="published_at" class="form-label">Date</label>
                            <input type="date"
                                class="form-control @error('published_at') is-invalid @enderror"
                                id="published_at"
                                name="published_at"
                                value="{{ old('published_at', $journalism->published_at ? $journalism->published_at->format('Y-m-d') : '') }}">
                            @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <div>
                                <!-- Delete Button -->
                                <button type="button"
                                    class="btn btn-danger"
                                    onclick="deleteArticle({{ $journalism->id }})">
                                    <i class="fas fa-trash me-2"></i>حذف المقال
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('admin.journalism.index') }}" class="btn btn-secondary me-2">
                                    إلغاء
                                </a>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save me-2"></i>تحديث
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Hidden Delete Form -->
                    <form id="delete-form-{{ $journalism->id }}"
                        action="{{ route('admin.journalism.destroy', $journalism) }}"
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
    // File input preview
    document.getElementById('file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const fileText = document.querySelector('.form-text');

        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            fileText.textContent = `File input (${fileSize} MB)`;
        } else {
            fileText.textContent = 'File input (0 B)';
        }
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = ['newspaper', 'description'];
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

    // Delete confirmation
    function deleteArticle(id) {
        if (confirm('هل أنت متأكد من حذف هذا المقال؟ لا يمكن التراجع عن هذا الإجراء.')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    // Show file preview for images
    document.getElementById('file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const existingPreview = document.getElementById('file-preview');

        if (existingPreview) {
            existingPreview.remove();
        }

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.createElement('div');
                preview.id = 'file-preview';
                preview.className = 'mt-2';
                preview.innerHTML = `
                    <label class="form-label">معاينة الصورة الجديدة:</label>
                    <div class="border rounded p-2 bg-light">
                        <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px;" class="img-thumbnail">
                    </div>
                `;
                document.getElementById('file').parentNode.parentNode.appendChild(preview);
            };
            reader.readAsDataURL(file);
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

    .btn-secondary {
        border-radius: 6px;
        padding: 8px 16px;
    }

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

    .current-file i {
        font-size: 1.2em;
    }

    #file-preview img {
        border-radius: 4px;
    }
</style>
@endsection