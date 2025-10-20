@extends('layouts.admin')

@section('title', 'تعديل الأغنية: ' . $song->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">تعديل الأغنية</h2>
        <p class="text-muted mb-0">تعديل أغنية في ألبوم: {{ $album->name }}</p>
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
                <form action="{{ route('admin.albums.songs.update', [$album, $song]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">عنوان الأغنية *</label>
                        <input type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            value="{{ old('title', $song->title) }}"
                            required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="collection_type" class="form-label">نوع الأغنية *</label>
                            <select class="form-select @error('collection_type') is-invalid @enderror"
                                id="collection_type"
                                name="collection_type"
                                required>
                                <option value="">اختر النوع</option>
                                <option value="national" {{ old('collection_type', $song->collection_type) == 'national' ? 'selected' : '' }}>الأعمال الوطنية</option>
                                <option value="emotional" {{ old('collection_type', $song->collection_type) == 'emotional' ? 'selected' : '' }}>الأعمال العاطفية</option>
                                <option value="patriotic" {{ old('collection_type', $song->collection_type) == 'patriotic' ? 'selected' : '' }}>الأعمال القومية</option>
                                <option value="heritage" {{ old('collection_type', $song->collection_type) == 'heritage' ? 'selected' : '' }}>الأعمال التراثية</option>
                                <option value="kids" {{ old('collection_type', $song->collection_type) == 'kids' ? 'selected' : '' }}>أغاني أطفال</option>
                            </select>
                            @error('collection_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="track_number" class="form-label">رقم المسار *</label>
                            <input type="number"
                                class="form-control @error('track_number') is-invalid @enderror"
                                id="track_number"
                                name="track_number"
                                value="{{ old('track_number', $song->track_number) }}"
                                min="1"
                                required>
                            @error('track_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="duration" class="form-label">مدة الأغنية (بالثواني)</label>
                        <input type="number"
                            class="form-control @error('duration') is-invalid @enderror"
                            id="duration"
                            name="duration"
                            value="{{ old('duration', $song->duration) }}"
                            min="1"
                            placeholder="مثال: 180 (3 دقائق)">
                        @error('duration')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">اختياري - مدة الأغنية بالثواني</div>
                    </div>



                    <!-- Audio File Section -->
                    <hr>
                    <h5 class="mb-3">
                        <i class="fas fa-file-audio me-2"></i>
                        الملف الصوتي
                    </h5>

                    <div class="mb-4">
                        <label for="audio_file" class="form-label">ملف الأغنية</label>

                        @if($song->audio_file)
                        <div class="current-file mb-3">
                            <label class="form-label small text-muted">الملف الحالي:</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <audio controls class="flex-grow-1">
                                    <source src="{{ asset('storage/' . $song->audio_file) }}" type="audio/mpeg">
                                    متصفحك لا يدعم تشغيل الملفات الصوتية
                                </audio>
                                <a href="{{ asset('storage/' . $song->audio_file) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    download>
                                    <i class="fas fa-download me-1"></i>
                                    تحميل
                                </a>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input"
                                    type="checkbox"
                                    id="remove_audio"
                                    name="remove_audio"
                                    value="1">
                                <label class="form-check-label text-danger" for="remove_audio">
                                    <i class="fas fa-trash me-1"></i>
                                    حذف الملف الصوتي الحالي
                                </label>
                            </div>
                        </div>
                        @endif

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
                                    {{ $song->audio_file ? 'استبدال الملف' : 'اختر ملف الأغنية' }}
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

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-admin">
                            <i class="fas fa-save me-2"></i>
                            حفظ التغييرات
                        </button>
                        <a href="{{ route('admin.albums.songs.index', $album) }}" class="btn btn-outline-secondary">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-admin">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات الأغنية
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">الألبوم:</small>
                    <div>{{ $album->name }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">تاريخ الإنشاء:</small>
                    <div>{{ $song->created_at->format('Y-m-d H:i') }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">آخر تحديث:</small>
                    <div>{{ $song->updated_at->format('Y-m-d H:i') }}</div>
                </div>

                @if($song->duration)
                <div class="mb-3">
                    <small class="text-muted">المدة:</small>
                    <div>{{ $song->formatted_duration }}</div>
                </div>
                @endif

                <div class="mb-3">
                    <small class="text-muted">النوع:</small>
                    <div>
                        <span class="badge bg-info">{{ $song->type_arabic }}</span>
                    </div>
                </div>

                @if($song->audio_file)
                <div class="mb-3">
                    <small class="text-muted">الملف الصوتي:</small>
                    <div class="small text-success">
                        <i class="fas fa-check-circle me-1"></i>
                        متوفر
                    </div>
                </div>
                @endif

                <hr>

                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-lightbulb me-1"></i>
                        تأكد من حفظ التغييرات قبل مغادرة الصفحة
                    </small>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    إجراءات سريعة
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($song->audio_file)
                    <button type="button"
                        class="btn btn-outline-success btn-sm"
                        onclick="playAudio('{{ asset('storage/' . $song->audio_file) }}', '{{ $song->title }}')">
                        <i class="fas fa-play me-2"></i>
                        تشغيل الأغنية
                    </button>

                    <a href="{{ asset('storage/' . $song->audio_file) }}"
                        class="btn btn-outline-primary btn-sm"
                        download>
                        <i class="fas fa-download me-2"></i>
                        تحميل الملف
                    </a>
                    @endif

                    <hr>

                    <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        onclick="deleteSong()">
                        <i class="fas fa-trash me-2"></i>
                        حذف الأغنية
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Audio Player Modal -->
<div class="modal fade" id="audioModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="audioModalTitle">تشغيل الأغنية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <audio id="audioPlayer" controls class="w-100">
                    متصفحك لا يدعم تشغيل الملفات الصوتية
                </audio>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">هل أنت متأكد من حذف الأغنية "{{ $song->title }}"؟</h6>

                <div class="alert alert-danger">
                    <strong>تحذير:</strong> سيتم حذف الأغنية والملف الصوتي نهائياً
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="confirmDelete">
                    <label class="form-check-label text-danger" for="confirmDelete">
                        أفهم أن هذا الإجراء لا يمكن التراجع عنه
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form action="{{ route('admin.albums.songs.destroy', [$album, $song]) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteButton" disabled>
                        <i class="fas fa-trash me-2"></i>
                        حذف الأغنية نهائياً
                    </button>
                </form>
            </div>
        </div>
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
                <div class="fw-medium">الملف الجديد:</div>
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

    function playAudio(audioUrl, title) {
        const audioPlayer = document.getElementById('audioPlayer');
        const audioTitle = document.getElementById('audioModalTitle');

        audioPlayer.src = audioUrl;
        audioTitle.textContent = title;

        const audioModal = new bootstrap.Modal(document.getElementById('audioModal'));
        audioModal.show();
    }

    function deleteSong() {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Enable/disable delete button based on confirmation
    document.getElementById('confirmDelete').addEventListener('change', function() {
        const deleteButton = document.getElementById('deleteButton');
        deleteButton.disabled = !this.checked;
    });

    // Stop audio when modal is closed
    document.getElementById('audioModal').addEventListener('hidden.bs.modal', function() {
        const audioPlayer = document.getElementById('audioPlayer');
        audioPlayer.pause();
        audioPlayer.currentTime = 0;
    });

    // Hide remove checkbox when new file is selected
    document.getElementById('audio_file').addEventListener('change', function() {
        const removeAudio = document.getElementById('remove_audio');
        if (removeAudio && this.files.length > 0) {
            removeAudio.checked = false;
        }
    });

    // Reset confirmation on modal close
    document.getElementById('deleteModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('confirmDelete').checked = false;
        document.getElementById('deleteButton').disabled = true;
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
                        helpText.textContent = `اختياري - مدة الأغنية بالثواني (${formatted})`;
                    }
                }
            }
        });
    }

    // Add hover and drag-drop effects for file upload
    document.addEventListener('DOMContentLoaded', function() {
        const fileContainer = document.querySelector('.file-upload-container');

        if (fileContainer) {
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
</style>
@endsection