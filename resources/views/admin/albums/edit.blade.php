@extends('layouts.admin')

@section('title', 'تعديل الألبوم: ' . $album->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">تعديل الألبوم</h2>
        <p class="text-muted mb-0">تعديل معلومات الألبوم: {{ $album->name }}</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('admin.albums.show', $album) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للتفاصيل
        </a>
        <a href="{{ route('admin.albums.index') }}" class="btn btn-outline-secondary">
            القائمة الرئيسية
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-admin">
            <div class="card-body">
                <form action="{{ route('admin.albums.update', $album) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">اسم الألبوم *</label>
                            <input type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name', $album->name) }}"
                                required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="artist" class="form-label">الفنان</label>
                            <input type="text"
                                class="form-control @error('artist') is-invalid @enderror"
                                id="artist"
                                name="artist"
                                value="{{ old('artist', $album->artist) }}">
                            @error('artist')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">وصف الألبوم</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="وصف مختصر عن الألبوم...">{{ old('description', $album->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">نوع الألبوم *</label>
                            <select class="form-select @error('type') is-invalid @enderror"
                                id="type"
                                name="type"
                                required>
                                <option value="">اختر نوع الألبوم</option>
                                <option value="1" {{ old('type', $album->type) == 1 ? 'selected' : '' }}>الأعمال الوطنية</option>
                                <option value="2" {{ old('type', $album->type) == 2 ? 'selected' : '' }}>الأعمال العاطفية</option>
                                <option value="3" {{ old('type', $album->type) == 3 ? 'selected' : '' }}>الأعمال القومية</option>
                                <option value="4" {{ old('type', $album->type) == 4 ? 'selected' : '' }}>الأعمال التراثية</option>
                                <option value="5" {{ old('type', $album->type) == 5 ? 'selected' : '' }}>أغاني أطفال</option>
                            </select>
                            @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="release_year" class="form-label">سنة الإصدار</label>
                            <input type="number"
                                class="form-control @error('release_year') is-invalid @enderror"
                                id="release_year"
                                name="release_year"
                                value="{{ old('release_year', $album->release_year) }}"
                                min="1950"
                                max="{{ date('Y') }}">
                            @error('release_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">صورة الألبوم</label>

                        @if($album->image)
                        <div class="current-image mb-3">
                            <label class="form-label small text-muted">الصورة الحالية:</label>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset('storage/' . $album->image) }}"
                                    alt="{{ $album->name }}"
                                    class="img-thumbnail"
                                    style="max-width: 150px;">
                                <div>
                                    <div class="form-check">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            id="remove_cover"
                                            name="remove_cover"
                                            value="1">
                                        <label class="form-check-label text-danger" for="remove_cover">
                                            <i class="fas fa-trash me-1"></i>
                                            حذف الصورة الحالية
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <input type="file"
                            class="form-control @error('image') is-invalid @enderror"
                            id="image"
                            name="image"
                            accept="image/*">
                        <div class="form-text">الصيغ المدعومة: JPEG, PNG, JPG, GIF. الحد الأقصى: 2 ميجابايت</div>
                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <!-- Image Preview -->
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <label class="form-label small text-muted">معاينة الصورة الجديدة:</label>
                            <img id="previewImage" src="" alt="معاينة الصورة" class="img-thumbnail" style="max-width: 200px;">
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input"
                                    type="checkbox"
                                    id="is_active"
                                    name="is_active"
                                    {{ old('is_active', $album->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    ألبوم نشط
                                </label>
                                <div class="form-text">سيكون الألبوم متاحاً للعرض في الموقع</div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input"
                                    type="checkbox"
                                    id="is_featured"
                                    name="is_featured"
                                    {{ old('is_featured', $album->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    ألبوم مميز
                                </label>
                                <div class="form-text">سيظهر الألبوم في القسم المميز</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-admin">
                            <i class="fas fa-save me-2"></i>
                            حفظ التغييرات
                        </button>
                        <a href="{{ route('admin.albums.show', $album) }}" class="btn btn-outline-secondary">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Album Information Card -->
        <div class="card card-admin">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات الألبوم
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">تاريخ الإنشاء:</small>
                    <div>{{ $album->created_at->format('Y-m-d H:i') }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">آخر تحديث:</small>
                    <div>{{ $album->updated_at->format('Y-m-d H:i') }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">عدد الأغاني:</small>
                    <div>
                        <span class="badge bg-secondary">{{ $album->songs->count() }}</span>
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">النوع الحالي:</small>
                    <div>
                        <span class="badge bg-info">{{ $album->type_arabic }}</span>
                    </div>
                </div>

                @if($album->artist)
                <div class="mb-3">
                    <small class="text-muted">الفنان:</small>
                    <div>{{ $album->artist }}</div>
                </div>
                @endif

                @if($album->release_year)
                <div class="mb-3">
                    <small class="text-muted">سنة الإصدار:</small>
                    <div>{{ $album->release_year }}</div>
                </div>
                @endif

                <hr>

                <div class="mb-3">
                    <h6 class="text-primary">الحالة الحالية:</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        @if($album->is_active)
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i>نشط
                        </span>
                        @else
                        <span class="badge bg-danger">
                            <i class="fas fa-times-circle me-1"></i>غير نشط
                        </span>
                        @endif

                        @if($album->is_featured)
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-star me-1"></i>مميز
                        </span>
                        @endif
                    </div>
                </div>

                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-lightbulb me-1"></i>
                        تأكد من حفظ التغييرات قبل مغادرة الصفحة
                    </small>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    إجراءات سريعة
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <!-- Toggle Active Status -->
                    <form action="{{ route('admin.albums.toggleActive', $album) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-{{ $album->is_active ? 'warning' : 'success' }} btn-sm w-100">
                            <i class="fas fa-{{ $album->is_active ? 'pause' : 'play' }} me-2"></i>
                            {{ $album->is_active ? 'إلغاء التفعيل' : 'تفعيل الألبوم' }}
                        </button>
                    </form>

                    <!-- Toggle Featured Status -->
                    <form action="{{ route('admin.albums.toggleFeatured', $album) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-{{ $album->is_featured ? 'secondary' : 'warning' }} btn-sm w-100">
                            <i class="fas fa-{{ $album->is_featured ? 'star-half-alt' : 'star' }} me-2"></i>
                            {{ $album->is_featured ? 'إلغاء التمييز' : 'تمييز الألبوم' }}
                        </button>
                    </form>

                    <hr>

                    <!-- Songs Management -->
                    @if(Route::has('admin.albums.songs.index'))
                    <a href="{{ route('admin.albums.songs.index', $album) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-music me-2"></i>
                        إدارة الأغاني ({{ $album->songs->count() }})
                    </a>
                    @endif

                    @if(Route::has('admin.albums.songs.create'))
                    <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-plus me-2"></i>
                        إضافة أغنية جديدة
                    </a>
                    @endif

                    <!-- View Album on Frontend (if route exists) -->
                    @if(Route::has('albums.show'))
                    <a href="{{ route('albums.show', $album) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-external-link-alt me-2"></i>
                        عرض في الموقع
                    </a>
                    @endif

                    <hr>

                    <!-- Danger Zone -->
                    <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        onclick="deleteAlbum()">
                        <i class="fas fa-trash me-2"></i>
                        حذف الألبوم
                    </button>
                </div>
            </div>
        </div>

        <!-- Album Statistics Card -->
        @if($album->songs->count() > 0)
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    إحصائيات الألبوم
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="text-primary mb-1">{{ $album->songs->count() }}</h5>
                            <small class="text-muted">إجمالي الأغاني</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success mb-1">{{ $album->songs->where('is_active', true)->count() }}</h5>
                        <small class="text-muted">أغاني نشطة</small>
                    </div>
                </div>

                @if($album->songs->where('is_active', false)->count() > 0)
                <div class="mt-2">
                    <small class="text-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        {{ $album->songs->where('is_active', false)->count() }} أغنية غير نشطة
                    </small>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Help Card -->
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-question-circle me-2"></i>
                    تعليمات التعديل
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-primary">أنواع الألبومات:</h6>
                    <ul class="list-unstyled small">
                        <li><strong>الأعمال الوطنية:</strong> الأغاني الوطنية والقومية</li>
                        <li><strong>الأعمال العاطفية:</strong> الأغاني العاطفية والرومانسية</li>
                        <li><strong>الأعمال القومية:</strong> الأغاني التي تعبر عن الهوية القومية</li>
                        <li><strong>الأعمال التراثية:</strong> الأغاني الشعبية والتراثية</li>
                        <li><strong>أغاني أطفال:</strong> الأغاني المخصصة للأطفال</li>
                    </ul>
                </div>

                <div class="mb-3">
                    <h6 class="text-primary">متطلبات الصورة:</h6>
                    <ul class="list-unstyled small">
                        <li>• الحد الأقصى: 2 ميجابايت</li>
                        <li>• الصيغ: JPEG, PNG, JPG, GIF</li>
                        <li>• الأبعاد المفضلة: 500x500 بكسل</li>
                    </ul>
                </div>

                <div class="alert alert-warning">
                    <small>
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        حذف الألبوم سيحذف جميع الأغاني والملفات المرتبطة به نهائياً
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">هل أنت متأكد من حذف الألبوم "{{ $album->name }}"؟</h6>
                <p class="text-center text-muted">هذا الإجراء لا يمكن التراجع عنه وسيؤدي إلى:</p>

                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <li>حذف الألبوم نهائياً من قاعدة البيانات</li>
                        <li>حذف جميع الأغاني المرتبطة بهذا الألبوم ({{ $album->songs->count() }} أغنية)</li>
                        <li>حذف جميع الملفات الصوتية وملفات التحميل</li>
                        <li>حذف صورة الألبوم من التخزين</li>
                    </ul>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="confirmDelete">
                    <label class="form-check-label text-danger" for="confirmDelete">
                        أفهم أن هذا الإجراء لا يمكن التراجع عنه
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>إلغاء
                </button>
                <form action="{{ route('admin.albums.destroy', $album) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteButton" disabled>
                        <i class="fas fa-trash me-2"></i>
                        حذف الألبوم نهائياً
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Image preview functionality
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });

    // Delete album function
    function deleteAlbum() {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Enable/disable delete button based on confirmation checkbox
    document.getElementById('confirmDelete').addEventListener('change', function() {
        const deleteButton = document.getElementById('deleteButton');
        deleteButton.disabled = !this.checked;
    });

    // Hide remove checkbox when new image is selected
    document.getElementById('image').addEventListener('change', function() {
        const removeCover = document.getElementById('remove_cover');
        if (removeCover && this.files.length > 0) {
            removeCover.checked = false;
        }
    });

    // Form validation before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const type = document.getElementById('type').value;

        if (!name) {
            e.preventDefault();
            alert('يرجى إدخال اسم الألبوم');
            document.getElementById('name').focus();
            return;
        }

        if (!type) {
            e.preventDefault();
            alert('يرجى اختيار نوع الألبوم');
            document.getElementById('type').focus();
            return;
        }
    });

    // Auto-save draft functionality (optional)
    let autoSaveTimer;

    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(function() {
            const formData = {
                name: document.getElementById('name').value,
                description: document.getElementById('description').value,
                artist: document.getElementById('artist').value,
                type: document.getElementById('type').value,
                release_year: document.getElementById('release_year').value
            };

            // Save to localStorage as draft
            localStorage.setItem('album_edit_draft_{{ $album->id }}', JSON.stringify(formData));
        }, 2000); // Save after 2 seconds of inactivity
    }

    // Add auto-save listeners
    ['name', 'description', 'artist', 'type', 'release_year'].forEach(function(fieldId) {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('input', autoSave);
            field.addEventListener('change', autoSave);
        }
    });

    // Clear draft on successful form submission
    document.querySelector('form').addEventListener('submit', function() {
        localStorage.removeItem('album_edit_draft_{{ $album->id }}');
    });

    // Load draft on page load (optional)
    window.addEventListener('load', function() {
        const draft = localStorage.getItem('album_edit_draft_{{ $album->id }}');
        if (draft) {
            try {
                const data = JSON.parse(draft);
                const confirmation = confirm('تم العثور على مسودة محفوظة، هل تريد استعادتها؟');
                if (confirmation) {
                    Object.keys(data).forEach(function(key) {
                        const field = document.getElementById(key);
                        if (field && data[key]) {
                            field.value = data[key];
                        }
                    });
                }
            } catch (e) {
                console.log('Error loading draft:', e);
            }
        }
    });
</script>
@endsection