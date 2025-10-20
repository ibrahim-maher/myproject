@extends('layouts.admin')

@section('title', 'إضافة مرفق جديد')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إضافة مرفق جديد</h3>
                    <a href="{{ route('admin.attachments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> العودة للقائمة
                    </a>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('admin.attachments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Attachment Type -->
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="type" class="form-label required">نوع المرفق</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required onchange="this.form.submit()">
                                        <option value="">اختر نوع المرفق</option>
                                        <option value="image" {{ old('type', request('type')) == 'image' ? 'selected' : '' }}>صورة</option>
                                        <option value="video" {{ old('type', request('type')) == 'video' ? 'selected' : '' }}>فيديو</option>
                                    </select>
                                    @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">اختر نوع المرفق لإظهار الخيارات المناسبة</small>
                                </div>
                            </div>

                            <!-- Title -->
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="title" class="form-label required">العنوان</label>
                                    <input type="text" name="title" id="title"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title') }}"
                                        maxlength="255"
                                        required
                                        placeholder="أدخل عنوان المرفق">
                                    @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="form-group mb-4">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea name="description" id="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="3"
                                placeholder="وصف اختياري للمرفق">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(old('type', request('type')) == 'image')
                        <!-- Image Upload Section -->
                        <div class="card bg-light mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-image"></i> رفع الصورة</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="file" class="form-label required">ملف الصورة</label>
                                    <input type="file" name="file" id="file"
                                        class="form-control-file @error('file') is-invalid @enderror"
                                        accept=".jpeg,.jpg,.png,.gif,.webp,.svg"
                                        required>
                                    <small class="form-text text-muted">
                                        <strong>الأنواع المسموحة:</strong> JPEG, PNG, JPG, GIF, WEBP, SVG<br>
                                        <strong>الحد الأقصى للحجم:</strong> 10 ميجابايت
                                    </small>
                                    @error('file')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(old('type', request('type')) == 'video')
                        <!-- Video Upload Section -->
                        <div class="card bg-light mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-video"></i> رفع الفيديو</h5>
                            </div>
                            <div class="card-body">
                                <!-- Video Upload Method -->
                                <div class="form-group mb-3">
                                    <label class="form-label required">طريقة رفع الفيديو</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-check form-check-card">
                                                <input class="form-check-input" type="radio" name="upload_method" id="upload_file" value="file"
                                                    {{ old('upload_method', request('upload_method')) == 'file' ? 'checked' : '' }}
                                                    onchange="this.form.submit()">
                                                <label class="form-check-label card-label" for="upload_file">
                                                    <div class="card h-100">
                                                        <div class="card-body text-center">
                                                            <i class="fas fa-upload fa-2x text-primary mb-2"></i>
                                                            <h6>رفع ملف فيديو</h6>
                                                            <small class="text-muted">رفع فيديو من جهازك</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check form-check-card">
                                                <input class="form-check-input" type="radio" name="upload_method" id="upload_youtube" value="youtube"
                                                    {{ old('upload_method', request('upload_method')) == 'youtube' ? 'checked' : '' }}
                                                    onchange="this.form.submit()">
                                                <label class="form-check-label card-label" for="upload_youtube">
                                                    <div class="card h-100">
                                                        <div class="card-body text-center">
                                                            <i class="fab fa-youtube fa-2x text-danger mb-2"></i>
                                                            <h6>رابط YouTube</h6>
                                                            <small class="text-muted">إضافة فيديو من YouTube</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    @error('upload_method')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if(old('upload_method', request('upload_method')) == 'file')
                                <!-- File Upload -->
                                <div class="form-group">
                                    <label for="file" class="form-label required">ملف الفيديو</label>
                                    <input type="file" name="file" id="file"
                                        class="form-control-file @error('file') is-invalid @enderror"
                                        accept=".mp4,.avi,.mov,.wmv,.flv,.webm,.mkv"
                                        required>
                                    <small class="form-text text-muted">
                                        <strong>الأنواع المسموحة:</strong> MP4, AVI, MOV, WMV, FLV, WEBM, MKV<br>
                                        <strong>الحد الأقصى للحجم:</strong> 100 ميجابايت
                                    </small>
                                    @error('file')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                @endif

                                @if(old('upload_method', request('upload_method')) == 'youtube')
                                <!-- YouTube URL -->
                                <div class="form-group">
                                    <label for="youtube_url" class="form-label required">رابط YouTube</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fab fa-youtube text-danger"></i>
                                            </span>
                                        </div>
                                        <input type="url" name="youtube_url" id="youtube_url"
                                            class="form-control @error('youtube_url') is-invalid @enderror"
                                            value="{{ old('youtube_url') }}"
                                            placeholder="https://www.youtube.com/watch?v=..."
                                            required>
                                    </div>
                                    <small class="form-text text-muted">
                                        <strong>الصيغ المدعومة:</strong><br>
                                        • https://www.youtube.com/watch?v=VIDEO_ID<br>
                                        • https://youtu.be/VIDEO_ID<br>
                                        • https://www.youtube.com/embed/VIDEO_ID
                                    </small>
                                    @error('youtube_url')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(!old('type', request('type')))
                        <!-- Instructions when no type selected -->
                        <div class="alert alert-info">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-1">اختر نوع المرفق</h5>
                                    <p class="mb-0">يرجى اختيار نوع المرفق (صورة أو فيديو) من القائمة أعلاه لإظهار خيارات الرفع المناسبة.</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Hidden inputs to maintain state -->
                        @if(old('type', request('type')))
                        <input type="hidden" name="type" value="{{ old('type', request('type')) }}">
                        @endif

                        @if(old('upload_method', request('upload_method')))
                        <input type="hidden" name="upload_method" value="{{ old('upload_method', request('upload_method')) }}">
                        @endif

                        <!-- Form Actions -->
                        <div class="form-group mt-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save"></i> حفظ المرفق
                                    </button>

                                    @if(old('type', request('type')) && old('type', request('type')) != '' && (old('upload_method', request('upload_method')) || old('type', request('type')) == 'image'))
                                    <button type="reset" class="btn btn-warning" onclick="window.location.href='{{ route('admin.attachments.create') }}'">
                                        <i class="fas fa-redo"></i> إعادة تعيين
                                    </button>
                                    @endif
                                </div>

                                <a href="{{ route('admin.attachments.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> إلغاء
                                </a>
                            </div>
                        </div>

                        <!-- Help Section -->
                        <div class="mt-4">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted">
                                        <i class="fas fa-question-circle"></i> تعليمات الاستخدام
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-primary">للصور:</h6>
                                            <ul class="small text-muted">
                                                <li>الأنواع المدعومة: JPEG, PNG, JPG, GIF, WEBP, SVG</li>
                                                <li>الحد الأقصى للحجم: 10 ميجابايت</li>
                                                <li>يُنصح بدقة لا تقل عن 800x600 بكسل</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-success">للفيديوهات:</h6>
                                            <ul class="small text-muted">
                                                <li>رفع ملف: الأنواع المدعومة MP4, AVI, MOV وغيرها</li>
                                                <li>الحد الأقصى للحجم: 100 ميجابايت</li>
                                                <li>YouTube: يدعم جميع أنواع روابط YouTube</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .required::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .form-check-card {
        position: relative;
    }

    .form-check-card .form-check-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .form-check-card .card {
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid #dee2e6;
    }

    .form-check-card .card:hover {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .form-check-card input:checked+.card-label .card {
        border-color: #007bff;
        background-color: #f8f9ff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .form-check-card input:checked+.card-label .card .card-body {
        color: #007bff;
    }

    .alert-info {
        border-left: 4px solid #17a2b8;
    }

    .card-label {
        cursor: pointer;
        width: 100%;
        margin-bottom: 0;
    }

    .form-control-file {
        display: block;
        width: 100%;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control-file:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .form-control-file.is-invalid {
        border-color: #dc3545;
    }

    .btn-lg {
        padding: 0.5rem 1.5rem;
        font-size: 1.125rem;
    }

    @media (max-width: 768px) {
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }

        .d-flex.justify-content-between>div {
            text-align: center;
        }
    }
</style>
@endsection