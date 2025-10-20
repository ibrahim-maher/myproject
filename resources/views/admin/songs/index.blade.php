@extends('layouts.admin')

@section('title', 'أغاني الألبوم: ' . $album->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">أغاني الألبوم</h2>
        <p class="text-muted mb-0">إدارة أغاني الألبوم: {{ $album->name }}</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            إضافة أغنية جديدة
        </a>
        <a href="{{ route('admin.albums.show', $album) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للألبوم
        </a>
    </div>
</div>

<div class="card card-admin">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-music me-2"></i>
            أغاني الألبوم ({{ $songs->total() }})
        </h5>
    </div>
    <div class="card-body">
        @if($songs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>اسم الأغنية</th>
                        <th>رقم المسار</th>
                        <th>النوع</th>
                        <th>المدة</th>
                        <th>الحالة</th>
                        <th>تاريخ الإضافة</th>
                        <th width="150">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($songs as $index => $song)
                    <tr>
                        <td>{{ ($songs->currentPage() - 1) * $songs->perPage() + $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    <i class="fas fa-music text-muted"></i>
                                </div>
                                <div>
                                    <div class="fw-medium">{{ $song->title }}</div>
                                    @if($song->lyrics)
                                    <small class="text-muted">
                                        <i class="fas fa-file-text me-1"></i>
                                        يحتوي على كلمات
                                    </small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($song->track_number)
                            <span class="badge bg-secondary">{{ $song->track_number }}</span>
                            @else
                            <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($song->collection_type)
                            <span class="badge bg-info">
                                @switch($song->collection_type)
                                @case('national')
                                الأعمال الوطنية
                                @break
                                @case('emotional')
                                الأعمال العاطفية
                                @break
                                @case('patriotic')
                                الأعمال القومية
                                @break
                                @case('heritage')
                                الأعمال التراثية
                                @break
                                @case('kids')
                                أغاني أطفال
                                @break
                                @default
                                {{ $song->collection_type }}
                                @endswitch
                            </span>
                            @else
                            <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($song->duration)
                            <span class="text-muted">{{ gmdate('i:s', $song->duration) }}</span>
                            @else
                            <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($song->is_active ?? true)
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
                                @if($song->audio_file)
                                <button type="button"
                                    class="btn btn-outline-success"
                                    onclick="playAudio('{{ asset('storage/' . $song->audio_file) }}', '{{ $song->title }}')"
                                    title="تشغيل">
                                    <i class="fas fa-play"></i>
                                </button>

                                <a href="{{ asset('storage/' . $song->audio_file) }}"
                                    class="btn btn-outline-primary"
                                    download
                                    title="تحميل">
                                    <i class="fas fa-download"></i>
                                </a>
                                @endif

                                <a href="{{ route('admin.albums.songs.edit', [$album, $song]) }}"
                                    class="btn btn-outline-primary"
                                    title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <button type="button"
                                    class="btn btn-outline-danger"
                                    onclick="deleteSong({{ $song->id }}, '{{ $song->title }}')"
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

        <!-- Pagination -->
        @if($songs->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $songs->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-5">
            <i class="fas fa-music fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">لا توجد أغاني في هذا الألبوم</h5>
            <p class="text-muted">ابدأ بإضافة أغنية جديدة لهذا الألبوم</p>
            <a href="{{ route('admin.albums.songs.create', $album) }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                إضافة أغنية جديدة
            </a>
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
                <h5 class="modal-title">تأكيد حذف الأغنية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">هل أنت متأكد من حذف الأغنية "<span id="songTitle"></span>"؟</h6>

                <div class="alert alert-danger">
                    <strong>تحذير:</strong> سيتم حذف الأغنية وجميع ملفاتها نهائياً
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
                <form id="deleteForm" method="POST" style="display: inline;">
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

    // Delete song function
    function deleteSong(songId, songTitle) {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const deleteForm = document.getElementById('deleteForm');
        const songTitleSpan = document.getElementById('songTitle');

        songTitleSpan.textContent = songTitle;
        deleteForm.action = `{{ route('admin.albums.songs.index', $album) }}/${songId}`;
        deleteModal.show();
    }

    // Enable/disable delete button based on confirmation
    document.getElementById('confirmDelete').addEventListener('change', function() {
        const deleteButton = document.getElementById('deleteButton');
        deleteButton.disabled = !this.checked;
    });

    // Reset modal when closed
    document.getElementById('deleteModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('confirmDelete').checked = false;
        document.getElementById('deleteButton').disabled = true;
    });
</script>
@endsection