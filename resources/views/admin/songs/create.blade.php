@extends('layouts.admin')

@section('title', 'إضافة أغنية جديدة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">إضافة أغنية جديدة</h2>
        <p class="text-muted mb-0">إضافة أغنية جديدة إلى الألبوم: {{ $album->name }}</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('admin.albums.songs.index', $album) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة لقائمة الأغاني
        </a>
        <a href="{{ route('admin.albums.show', $album) }}" class="btn btn-outline-secondary">
            عرض الألبوم
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-admin">
            <div class="card-body">
                <form action="{{ route('admin.albums.songs.store', $album) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Song Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label">اسم الأغنية *</label>
                        <input type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="أدخل اسم الأغنية"
                            required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- Collection Type -->
                        <div class="col-md-6 mb-3">
                            <label for="collection_type" class="form-label">نوع المجموعة *</label>
                            <select class="form-select @error('collection_type') is-invalid @enderror"
                                id="collection_type"
                                name="collection_type"
                                required>
                                <option value="">اختر نوع المجموعة</option>
                                <option value="national" {{ old('collection_type', $album->type_string ?? '') == 'national' ? 'selected' : '' }}>الأعمال الوطنية</option>
                                <option value="emotional" {{ old('collection_type', $album->type_string ?? '') == 'emotional' ? 'selected' : '' }}>الأعمال العاطفية</option>
                                <option value="patriotic" {{ old('collection_type', $album->type_string ?? '') == 'patriotic' ? 'selected' : '' }}>الأعمال القومية</option>
                                <option value="heritage" {{ old('collection_type', $album->type_string ?? '') == 'heritage' ? 'selected' : '' }}>الأعمال التراثية</option>
                                <option value="kids" {{ old('collection_type', $album->type_string ?? '') == 'kids' ? 'selected' : '' }}>أغاني أطفال</option>
                            </select>
                            @error('collection_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Track Number -->
                        <div class="col-md-6 mb-3">
                            <label for="track_number" class="form-label">رقم المسار *</label>
                            <input type="number"
                                class="form-control @error('track_number') is-invalid @enderror"
                                id="track_number"
                                name="track_number"
                                value="{{ old('track_number', ($album->songs()->max('track_number') ?? 0) + 1) }}"
                                min="1"
                                required>
                            @error('track_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Duration (Optional) -->
                    <div class="mb-3">
                        <label for="duration" class="form-label">مدة الأغنية (بالثواني)</label>
                        <input type="number"
                            class="form-control @error('duration') is-invalid @enderror"
                            id="duration"
                            name="duration"
                            value="{{ old('duration') }}"
                            placeholder="مثال: 180 (3 دقائق)"
                            min="1">
                        @error('duration')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">اختياري - يمكن تركه فارغاً إذا لم يكن معروفاً</div>
                    </div>



                    <!-- Audio File Section -->
                    <hr>
                    <h5 class="mb-3">
                        <i class="fas fa-file-audio me-2"></i>
                        الملف الصوتي
                    </h5>

                    <div class="mb-4">
                        <label for="audio_file" class="form-label">ملف الأغنية</label>
                        <div class="file-upload-container border border-2 border-dashed rounded p-4 text-center">
                            <i class="fas fa-music mb-2 text-muted" style="font-size: 2rem;"></i>
                            <div class="mb-2">
                                <input type="file"
                                    class="form-control @error('audio_file') is-invalid @enderror"
                                    id="audio_file"
                                    name="audio_file"
                                    accept="audio/*"
                                    style="display: none;"
                                    onchange="updateFileName(this, 'audio-file-name')">
                                <label for="audio_file" class="btn btn-outline-primary" style="cursor: pointer;">
                                    <i class="fas fa-upload me-1"></i>
                                    اختر ملف الأغنية
                                </label>
                            </div>
                            <small class="text-muted d-block">الصيغ المدعومة: MP3, WAV, M4A, AAC, FLAC</small>
                            <small class="text-muted">الحد الأقصى: 100 ميجابايت</small>
                            <div id="audio-file-name" class="mt-2 text-info" style="display: none;"></div>
                        </div>
                        @error('audio_file')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            سيتم استخدام نفس الملف للاستماع والتحميل
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <hr>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>
                            حفظ الأغنية
                        </button>
                        <a href="{{ route('admin.albums.songs.index', $album) }}" class="btn btn-outline-secondary">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Album Information -->
        <div class="card card-admin">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات الألبوم
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">اسم الألبوم:</small>
                    <div class="fw-medium">{{ $album->name }}</div>
                </div>

                @if($album->artist)
                <div class="mb-3">
                    <small class="text-muted">الفنان:</small>
                    <div>{{ $album->artist }}</div>
                </div>
                @endif

                <div class="mb-3">
                    <small class="text-muted">نوع الألبوم:</small>
                    <div>
                        <span class="badge bg-info">{{ $album->type_arabic }}</span>
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">عدد الأغاني الحالية:</small>
                    <div>
                        <span class="badge bg-secondary">{{ $album->songs->count() }}</span>
                    </div>
                </div>

                @if($album->release_year)
                <div class="mb-3">
                    <small class="text-muted">سنة الإصدار:</small>
                    <div>{{ $album->release_year }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Help and Guidelines -->
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-question-circle me-2"></i>
                    إرشادات الإضافة
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-primary">أنواع المجموعات:</h6>
                    <ul class="list-unstyled small">
                        <li><strong>الأعمال الوطنية:</strong> الأغاني الوطنية والقومية</li>
                        <li><strong>الأعمال العاطفية:</strong> الأغاني العاطفية والرومانسية</li>
                        <li><strong>الأعمال القومية:</strong> أغاني تعبر عن الهوية القومية</li>
                        <li><strong>الأعمال التراثية:</strong> الأغاني الشعبية والتراثية</li>
                        <li><strong>أغاني أطفال:</strong> الأغاني المخصصة للأطفال</li>
                    </ul>
                </div>

                <div class="mb-3">
                    <h6 class="text-primary">متطلبات الملف الصوتي:</h6>
                    <ul class="list-unstyled small">
                        <li>• الحد الأقصى: 100 ميجابايت</li>
                        <li>• الصيغ المدعومة: MP3, WAV, M4A, AAC, FLAC</li>
                        <li>• يُفضل جودة عالية للاستخدام المزدوج</li>
                        <li>• سيتم استخدامه للاستماع والتحميل</li>
                    </ul>
                </div>

                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-lightbulb me-1"></i>
                        ملف واحد يخدم غرضين: الاستماع في الموقع والتحميل للمستخدمين
                    </small>
                </div>
            </div>
        </div>

        <!-- Current Album Songs -->
        @if($album->songs->count() > 0)
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-music me-2"></i>
                    أغاني الألبوم الحالية
                </h6>
            </div>
            <div class="card-body">
                @foreach($album->songs->sortBy('track_number')->take(5) as $song)
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-secondary me-2">{{ $song->track_number }}</span>
                    <div class="flex-grow-1">
                        <div class="small fw-medium">{{ Str::limit($song->title, 25) }}</div>
                    </div>
                </div>
                @endforeach

                @if($album->songs->count() > 5)
                <div class="text-center mt-2">
                    <small class="text-muted">وعدد {{ $album->songs->count() - 5 }} أغاني أخرى...</small>
                </div>
                @endif

                <div class="text-center mt-3">
                    <a href="{{ route('admin.albums.songs.index', $album) }}" class="btn btn-sm btn-outline-info">
                        عرض جميع الأغاني
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateFileName(input, targetId) {
        const file = input.files[0];
        const target = document.getElementById(targetId);
        const container = input.closest('.file-upload-container');

        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            target.innerHTML = `
                <div class="fw-medium">الملف المحدد:</div>
                <div class="small">${file.name}</div>
                <div class="small text-muted">${fileSize} ميجابايت</div>
            `;
            target.style.display = 'block';

            // Add visual feedback to the container
            container.classList.remove('border-dashed');
            container.classList.add('border-success');
            container.style.backgroundColor = '#f8f9fa';
        } else {
            target.style.display = 'none';
            // Reset container style
            container.classList.add('border-dashed');
            container.classList.remove('border-success');
            container.style.backgroundColor = '';
        }
    }

    // Add hover and drag-drop effects for file upload
    document.addEventListener('DOMContentLoaded', function() {
        const fileContainer = document.querySelector('.file-upload-container');

        // Hover effects
        fileContainer.addEventListener('mouseenter', function() {
            if (!this.classList.contains('border-success')) {
                this.style.borderColor = '#007bff';
                this.style.backgroundColor = '#f8f9fa';
            }
        });

        fileContainer.addEventListener('mouseleave', function() {
            if (!this.classList.contains('border-success')) {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            }
        });

        // Drag and drop effects
        fileContainer.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#007bff';
            this.style.backgroundColor = '#e3f2fd';
        });

        fileContainer.addEventListener('dragleave', function(e) {
            e.preventDefault();
            if (!this.classList.contains('border-success')) {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            }
        });

        fileContainer.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.backgroundColor = '';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const input = this.querySelector('input[type="file"]');
                input.files = files;

                // Trigger change event
                const event = new Event('change', {
                    bubbles: true
                });
                input.dispatchEvent(event);
            }
        });

        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const collectionType = document.getElementById('collection_type').value;
            const trackNumber = document.getElementById('track_number').value;

            if (!title) {
                e.preventDefault();
                alert('يرجى إدخال اسم الأغنية');
                document.getElementById('title').focus();
                return false;
            }

            if (!collectionType) {
                e.preventDefault();
                alert('يرجى اختيار نوع المجموعة');
                document.getElementById('collection_type').focus();
                return false;
            }

            if (!trackNumber) {
                e.preventDefault();
                alert('يرجى إدخال رقم المسار');
                document.getElementById('track_number').focus();
                return false;
            }

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الحفظ...';
            submitBtn.disabled = true;

            // If form fails validation, restore button
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 10000);
        });

        // Duration helper
        const durationInput = document.getElementById('duration');
        if (durationInput) {
            durationInput.addEventListener('blur', function() {
                if (this.value) {
                    const seconds = parseInt(this.value);
                    if (seconds > 0) {
                        const minutes = Math.floor(seconds / 60);
                        const remainingSeconds = seconds % 60;
                        const formatted = `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;

                        // Show formatted time as help text
                        let helpText = this.nextElementSibling;
                        while (helpText && !helpText.classList.contains('form-text')) {
                            helpText = helpText.nextElementSibling;
                        }
                        if (helpText) {
                            helpText.textContent = `اختياري - يمكن تركه فارغاً إذا لم يكن معروفاً (${formatted})`;
                        }
                    }
                }
            });
        }
    });
</script>

<style>
    /* Enhanced styling for file upload container */
    .file-upload-container {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .file-upload-container:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .file-upload-container.border-success {
        background-color: #f8f9fa !important;
    }

    /* Button enhancements */
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Form control focus states */
    .form-control:focus,
    .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Card enhancements */
    .card-admin {
        border: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection