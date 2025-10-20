@extends('admin.layouts.app')

@section('title', 'تفاصيل الألبوم: ' . $album->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">تفاصيل الألبوم</h2>
        <p class="text-muted mb-0">عرض معلومات وأغاني الألبوم</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('admin.albums.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للقائمة
        </a>
        <a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>
            تعديل الألبوم
        </a>
        <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-admin">
            <i class="fas fa-plus me-2"></i>
            إضافة أغنية
        </a>
    </div>
</div>

<div class="row">
    <!-- Album Info -->
    <div class="col-lg-4">
        <div class="card card-admin">
            <div class="card-body text-center">
                @if($album->image)
                <img src="{{ asset('storage/' . $album->image) }}"
                    alt="{{ $album->name }}"
                    class="img-fluid rounded mb-3"
                    style="max-width: 300px; width: 100%;">
                @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                    style="height: 300px;">
                    <i class="fas fa-music fa-3x text-muted"></i>
                </div>
                @endif

                <h4 class="mb-2">{{ $album->name }}</h4>
                <p class="text-muted mb-3">{{ $album->artist ?? 'عبد العزيز ناصر' }}</p>

                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="text-muted small">النوع</div>
                        <span class="badge bg-info">{{ $album->type_arabic }}</span>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small">السنة</div>
                        <strong>{{ $album->release_year ?? 'غير محدد' }}</strong>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small">الأغاني</div>
                        <strong>{{ $album->songs->count() }}</strong>
                    </div>
                </div>

                <div class="mb-3">
                    @if($album->is_active)
                    <span class="badge bg-success me-2">نشط</span>
                    @else
                    <span class="badge bg-danger me-2">غير نشط</span>
                    @endif

                    @if($album->is_featured)
                    <span class="badge bg-warning text-dark">مميز</span>
                    @endif
                </div>

                @if($album->description)
                <div class="text-start">
                    <h6>الوصف:</h6>
                    <p class="text-muted small">{{ $album->description }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Songs List -->
    <div class="col-lg-8">
        <div class="card card-admin">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-music me-2"></i>
                    قائمة الأغاني ({{ $album->songs->count() }})
                </h5>
                <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-sm btn-admin">
                    <i class="fas fa-plus me-1"></i>
                    إضافة أغنية
                </a>
            </div>
            <div class="card-body">
                @if($album->songs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-admin">
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>عنوان الأغنية</th>
                                <th>النوع</th>
                                <th>المدة</th>
                                <th>الملفات</th>
                                <th style="width: 150px;">العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($album->songs->sortBy('track_number') as $song)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $song->track_number }}</span>
                                </td>
                                <td>
                                    <strong>{{ $song->title }}</strong>
                                    @if($song->lyrics)
                                    <br><small class="text-muted">يحتوي على كلمات</small>
                                    @endif
                                </td>
                                <td>
                                    @php
                                    $collectionTypes = [
                                    'national' => 'وطنية',
                                    'folk' => 'فولكلورية',
                                    'emotional' => 'عاطفية'
                                    ];
                                    @endphp
                                    <span class="badge bg-info">
                                        {{ $collectionTypes[$song->collection_type] ?? $song->collection_type }}
                                    </span>
                                </td>
                                <td>
                                    @if($song->duration)
                                    {{ gmdate('i:s', $song->duration) }}
                                    @else
                                    <span class="text-muted">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if($song->audio_file)
                                        <span class="badge bg-success" title="ملف الاستماع">
                                            <i class="fas fa-play"></i>
                                        </span>
                                        @endif
                                        @if($song->download_file)
                                        <span class="badge bg-primary" title="ملف التحميل">
                                            <i class="fas fa-download"></i>
                                        </span>
                                        @endif
                                        @if(!$song->audio_file && !$song->download_file)
                                        <span class="text-muted small">لا توجد ملفات</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if($song->audio_file)
                                        <button type="button"
                                            class="btn btn-outline-success"
                                            onclick="playAudio('{{ asset('storage/' . $song->audio_file) }}')"
                                            title="تشغيل">
                                            <i class="fas fa-play"></i>
                                        </button>
                                        @endif
                                        <a href="{{ route('admin.albums.songs.edit', [$album, $song]) }}"
                                            class="btn btn-outline-warning"
                                            title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button"
                                            class="btn btn-outline-danger"
                                            onclick="deleteSong({{ $song->id }})"
                                            title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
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
                    <p class="text-muted">ابدأ بإضافة أغنية جديدة</p>
                    <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-admin">
                        <i class="fas fa-plus me-2"></i>
                        إضافة أغنية جديدة
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Audio Player Modal -->
<div class="modal fade" id="audioModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تشغيل الأغنية</h5>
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

<!-- Delete Song Modal -->
<div class="modal fade" id="deleteSongModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف هذه الأغنية؟ هذا الإجراء لا يمكن التراجع عنه.</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    سيتم حذف جميع الملفات المرتبطة بهذه الأغنية
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteSongForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>
                        حذف الأغنية
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function playAudio(audioUrl) {
        const audioPlayer = document.getElementById('audioPlayer');
        audioPlayer.src = audioUrl;

        const audioModal = new bootstrap.Modal(document.getElementById('audioModal'));
        audioModal.show();
    }

    function deleteSong(songId) {
        const deleteForm = document.getElementById('deleteSongForm');
        deleteForm.action = `/admin/albums/{{ $album->id }}/songs/${songId}`;

        const deleteModal = new bootstrap.Modal(document.getElementById('deleteSongModal'));
        deleteModal.show();
    }

    // Stop audio when modal is closed
    document.getElementById('audioModal').addEventListener('hidden.bs.modal', function() {
        const audioPlayer = document.getElementById('audioPlayer');
        audioPlayer.pause();
        audioPlayer.currentTime = 0;
    });
</script>
@endsection