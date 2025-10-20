@extends('layouts.admin')

@section('title', 'تفاصيل الألبوم: ' . $album->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">تفاصيل الألبوم</h2>
        <p class="text-muted mb-0">عرض تفاصيل الألبوم: {{ $album->name }}</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-primary">
            <i class="fas fa-edit me-2"></i>
            تعديل الألبوم
        </a>
        <a href="{{ route('admin.albums.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للقائمة
        </a>
    </div>
</div>

<div class="row">
    <!-- Album Information -->
    <div class="col-lg-8">
        <div class="card card-admin">
            <div class="card-body">
                <div class="row">
                    <!-- Album Cover -->
                    <div class="col-md-4 text-center">
                        @if($album->image)
                        <img src="{{ asset('storage/' . $album->image) }}"
                            alt="{{ $album->name }}"
                            class="img-fluid rounded shadow-sm mb-3"
                            style="max-width: 250px; max-height: 250px; object-fit: cover;">
                        @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                            style="width: 250px; height: 250px; margin: 0 auto;">
                            <div class="text-center text-muted">
                                <i class="fas fa-music fa-3x mb-2"></i>
                                <div>لا توجد صورة</div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Album Details -->
                    <div class="col-md-8">
                        <h3 class="mb-3">{{ $album->name }}</h3>

                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <strong>الفنان:</strong>
                                <div class="text-muted">{{ $album->artist ?? 'غير محدد' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <strong>نوع الألبوم:</strong>
                                <div>
                                    <span class="badge bg-info">{{ $album->type_arabic }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <strong>سنة الإصدار:</strong>
                                <div class="text-muted">{{ $album->release_year ?? 'غير محددة' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <strong>عدد الأغاني:</strong>
                                <div class="text-muted">{{ $album->songs->count() }} أغنية</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <strong>الحالة:</strong>
                                <div>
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
                                    <span class="badge bg-warning text-dark ms-1">
                                        <i class="fas fa-star me-1"></i>مميز
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <strong>تاريخ الإنشاء:</strong>
                                <div class="text-muted">{{ $album->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>

                        @if($album->description)
                        <div class="mb-3">
                            <strong>الوصف:</strong>
                            <div class="text-muted">{{ $album->description }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Songs Section -->
        <div class="card card-admin mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-music me-2"></i>
                    أغاني الألبوم ({{ $album->songs->count() }})
                </h5>
                @if(Route::has('admin.albums.songs.create'))
                <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus me-1"></i>
                    إضافة أغنية
                </a>
                @endif
            </div>
            <div class="card-body">
                @if($album->songs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>اسم الأغنية</th>
                                <th>المدة</th>
                                <th>الحالة</th>
                                <th>تاريخ الإضافة</th>
                                <th width="120">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($album->songs as $index => $song)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($song->cover_image)
                                        <img src="{{ asset('storage/' . $song->cover_image) }}"
                                            alt="{{ $song->title }}"
                                            class="rounded me-2"
                                            style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            <i class="fas fa-music text-muted"></i>
                                        </div>
                                        @endif
                                        <div>
                                            <div class="fw-medium">{{ $song->title }}</div>
                                            @if($song->artist && $song->artist !== $album->artist)
                                            <small class="text-muted">{{ $song->artist }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($song->duration)
                                    <span class="text-muted">{{ $song->duration }}</span>
                                    @else
                                    <small class="text-muted">غير محدد</small>
                                    @endif
                                </td>
                                <td>
                                    @if($song->is_active)
                                    <span class="badge bg-success">نشط</span>
                                    @else
                                    <span class="badge bg-secondary">معطل</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $song->created_at->format('Y-m-d') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if(Route::has('admin.songs.show'))
                                        <a href="{{ route('admin.songs.show', $song) }}"
                                            class="btn btn-outline-info"
                                            title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @endif

                                        @if(Route::has('admin.songs.edit'))
                                        <a href="{{ route('admin.songs.edit', $song) }}"
                                            class="btn btn-outline-primary"
                                            title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endif

                                        @if($song->audio_file)
                                        <button type="button"
                                            class="btn btn-outline-success"
                                            onclick="playAudio('{{ asset('storage/' . $song->audio_file) }}', '{{ $song->title }}')"
                                            title="تشغيل">
                                            <i class="fas fa-play"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-music fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">لا توجد أغاني في هذا الألبوم</h5>
                    <p class="text-muted">ابدأ بإضافة أغنية جديدة لهذا الألبوم</p>
                    @if(Route::has('admin.albums.songs.create'))
                    <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        إضافة أغنية جديدة
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card card-admin">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    إجراءات سريعة
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <!-- Toggle Active Status -->
                    <form action="{{ route('admin.albums.toggleActive', $album) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-{{ $album->is_active ? 'warning' : 'success' }} btn-sm w-100">
                            <i class="fas fa-{{ $album->is_active ? 'pause' : 'play' }} me-2"></i>
                            {{ $album->is_active ? 'إلغاء التفعيل' : 'تفعيل الألبوم' }}
                        </button>
                    </form>

                    <!-- Toggle Featured Status -->
                    <form action="{{ route('admin.albums.toggleFeatured', $album) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-{{ $album->is_featured ? 'secondary' : 'warning' }} btn-sm w-100">
                            <i class="fas fa-{{ $album->is_featured ? 'star-half-alt' : 'star' }} me-2"></i>
                            {{ $album->is_featured ? 'إلغاء التمييز' : 'تمييز الألبوم' }}
                        </button>
                    </form>

                    <hr>

                    <!-- Edit Album -->
                    <a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-edit me-2"></i>
                        تعديل الألبوم
                    </a>

                    <!-- Songs Management -->
                    @if(Route::has('admin.albums.songs.index'))
                    <a href="{{ route('admin.albums.songs.index', $album) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-list me-2"></i>
                        إدارة الأغاني
                    </a>
                    @endif

                    @if(Route::has('admin.albums.songs.create'))
                    <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-plus me-2"></i>
                        إضافة أغنية جديدة
                    </a>
                    @endif

                    <!-- View on Frontend -->
                    @if(Route::has('albums.show'))
                    <a href="{{ route('albums.show', $album) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-external-link-alt me-2"></i>
                        عرض في الموقع
                    </a>
                    @endif

                    <hr>

                    <!-- Delete Album -->
                    <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        onclick="deleteAlbum()">
                        <i class="fas fa-trash me-2"></i>
                        حذف الألبوم
                    </button>
                </div>
            </div>
        </div>

        <!-- Album Statistics -->
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    إحصائيات الألبوم
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="border-end">
                            <h4 class="text-primary mb-1">{{ $album->songs->count() }}</h4>
                            <small class="text-muted">إجمالي الأغاني</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border-end">
                            <h4 class="text-success mb-1">{{ $album->songs->where('is_active', true)->count() }}</h4>
                            <small class="text-muted">أغاني نشطة</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <h4 class="text-warning mb-1">{{ $album->songs->where('is_active', false)->count() }}</h4>
                        <small class="text-muted">أغاني معطلة</small>
                    </div>
                </div>

                @if($album->songs->count() > 0)
                <div class="progress mb-2" style="height: 8px;">
                    @php
                    $activePercentage = ($album->songs->where('is_active', true)->count() / $album->songs->count()) * 100;
                    @endphp
                    <div class="progress-bar bg-success"
                        style="width: {{ $activePercentage }}%"
                        title="الأغاني النشطة: {{ number_format($activePercentage, 1) }}%"></div>
                </div>
                <small class="text-muted">
                    {{ number_format($activePercentage, 1) }}% من الأغاني نشطة
                </small>
                @endif
            </div>
        </div>

        <!-- Album Details -->
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    تفاصيل إضافية
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">معرف الألبوم:</small>
                    <div><code>{{ $album->id }}</code></div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">تاريخ الإنشاء:</small>
                    <div>{{ $album->created_at->format('Y-m-d H:i:s') }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">آخر تحديث:</small>
                    <div>{{ $album->updated_at->format('Y-m-d H:i:s') }}</div>
                </div>

                @if($album->updated_at != $album->created_at)
                <div class="mb-3">
                    <small class="text-muted">تم التحديث منذ:</small>
                    <div>{{ $album->updated_at->diffForHumans() }}</div>
                </div>
                @endif

                <div class="mb-3">
                    <small class="text-muted">حجم الصورة:</small>
                    <div>
                        @if($album->image && Storage::disk('public')->exists($album->image))
                        {{ number_format(Storage::disk('public')->size($album->image) / 1024, 2) }} KB
                        @else
                        غير متوفرة
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        @if($album->songs->count() > 0)
        <div class="card card-admin mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    الأغاني الحديثة
                </h6>
            </div>
            <div class="card-body">
                @foreach($album->songs->sortByDesc('created_at')->take(3) as $song)
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-music text-muted small"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-medium">{{ Str::limit($song->title, 30) }}</div>
                        <small class="text-muted">{{ $song->created_at->diffForHumans() }}</small>
                    </div>
                    @if($song->is_active)
                    <span class="badge bg-success badge-sm">نشط</span>
                    @else
                    <span class="badge bg-secondary badge-sm">معطل</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Audio Player Modal -->
<div class="modal fade" id="audioPlayerModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="audioPlayerTitle">تشغيل الأغنية</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <audio controls class="w-100" id="audioPlayer">
                    <source src="" type="audio/mpeg">
                    متصفحك لا يدعم تشغيل الصوت
                </audio>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد حذف الألبوم</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">هل أنت متأكد من حذف الألبوم "{{ $album->name }}"؟</h6>

                <div class="alert alert-danger">
                    <strong>تحذير:</strong> سيتم حذف الألبوم و {{ $album->songs->count() }} أغنية نهائياً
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
                <form action="{{ route('admin.albums.destroy', $album) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteButton" disabled>
                        <i class="fas fa-trash me-2"></i>
                        حذف نهائياً
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Audio player function
    function playAudio(audioUrl, title) {
        const modal = new bootstrap.Modal(document.getElementById('audioPlayerModal'));
        const audioPlayer = document.getElementById('audioPlayer');
        const audioTitle = document.getElementById('audioPlayerTitle');

        audioTitle.textContent = title;
        audioPlayer.src = audioUrl;
        modal.show();

        // Stop audio when modal is closed
        document.getElementById('audioPlayerModal').addEventListener('hidden.bs.modal', function() {
            audioPlayer.pause();
            audioPlayer.currentTime = 0;
        });
    }

    // Delete album function
    function deleteAlbum() {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Enable/disable delete button based on confirmation
    document.getElementById('confirmDelete').addEventListener('change', function() {
        const deleteButton = document.getElementById('deleteButton');
        deleteButton.disabled = !this.checked;
    });

    // Copy album ID to clipboard
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            // Show tooltip or notification
            const tooltip = bootstrap.Tooltip.getInstance(event.target) || new bootstrap.Tooltip(event.target);
            tooltip.show();
            setTimeout(() => tooltip.hide(), 2000);
        });
    }

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection