@extends('layouts.admin')

@section('title', 'إنشاء ألبوم جديد')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">إنشاء ألبوم جديد</h2>
        <p class="text-muted mb-0">إضافة ألبوم موسيقي جديد إلى المجموعة</p>
    </div>
    <a href="{{ route('admin.albums.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-2"></i>
        العودة للقائمة
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-admin">
            <div class="card-body">
                <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">اسم الألبوم *</label>
                            <input type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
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
                                value="{{ old('artist', 'عبد العزيز ناصر') }}">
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
                            placeholder="وصف مختصر عن الألبوم...">{{ old('description') }}</textarea>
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
                                <option value="1" {{ old('type') == '1' ? 'selected' : '' }}>الأعمال الوطنية</option>
                                <option value="2" {{ old('type') == '2' ? 'selected' : '' }}>الأعمال العاطفية</option>
                                <option value="3" {{ old('type') == '3' ? 'selected' : '' }}>الأعمال القومية</option>
                                <option value="4" {{ old('type') == '4' ? 'selected' : '' }}>الأعمال التراثية</option>
                                <option value="5" {{ old('type') == '5' ? 'selected' : '' }}>أغاني أطفال</option>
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
                                value="{{ old('release_year') }}"
                                min="1950"
                                max="{{ date('Y') }}">
                            @error('release_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">صورة الألبوم</label>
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
                                    {{ old('is_active', true) ? 'checked' : '' }}>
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
                                    {{ old('is_featured') ? 'checked' : '' }}>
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
                            حفظ الألبوم
                        </button>
                        <a href="{{ route('admin.albums.index') }}" class="btn btn-outline-secondary">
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
                    معلومات مفيدة
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-primary">أنواع الألبومات:</h6>
                    <ul class="list-unstyled small">
                        <li><strong>الأعمال الوطنية:</strong> الأغاني التراثية والوطنية</li>
                        <li><strong>الأعمال العاطفية:</strong> الأغاني العاطفية والرومانسية</li>
                        <li><strong>الأعمال القومية:</strong> الأغاني القومية والوطنية</li>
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

                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-lightbulb me-1"></i>
                        بعد إنشاء الألبوم، يمكنك إضافة الأغاني من صفحة تفاصيل الألبوم
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
</script>
@endsection