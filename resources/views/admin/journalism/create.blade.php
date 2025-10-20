@extends('layouts.admin')

@section('title', 'إضافة مقال صحفي جديد')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>إضافة مقال صحفي جديد</h1>
                <a href="{{ route('admin.journalism.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>العودة للقائمة
                </a>
            </div>

            <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body">
                    <form action="{{ route('admin.journalism.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Newspaper Name -->
                        <div class="mb-3">
                            <label for="newspaper" class="form-label">Enter newspaper Name</label>
                            <input type="text"
                                class="form-control @error('newspaper') is-invalid @enderror"
                                id="newspaper"
                                name="newspaper"
                                placeholder="name"
                                value="{{ old('newspaper') }}"
                                required>
                            @error('newspaper')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Upload -->
                        <div class="mb-3">
                            <label for="file" class="form-label">Enter file</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-paperclip"></i>
                                </span>
                                <input type="file"
                                    class="form-control @error('file') is-invalid @enderror"
                                    id="file"
                                    name="file"
                                    accept=".jpeg,.jpg,.png,.gif,.pdf"
                                    required>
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
                                <option value="" disabled selected>Select</option>
                                <option value="0" {{ old('is_local') === '0' ? 'selected' : '' }}>الصحافة العربية</option>
                                <option value="1" {{ old('is_local') === '1' ? 'selected' : '' }}>الصحافة المحلية</option>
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
                                required>{{ old('description') }}</textarea>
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
                                value="{{ old('published_at') }}">
                            @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fas fa-save me-2"></i>SUBMIT
                            </button>
                        </div>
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
        const requiredFields = ['newspaper', 'file', 'description'];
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

    .btn-secondary {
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
</style>
@endsection