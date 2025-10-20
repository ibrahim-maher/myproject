@extends('layouts.admin')

@section('title', 'إدارة الألبومات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">إدارة الألبومات</h2>
        <p class="text-muted mb-0">عرض وإدارة جميع الألبومات الموسيقية</p>
    </div>
    <a href="{{ route('admin.albums.create') }}" class="btn btn-admin">
        <i class="fas fa-plus me-2"></i>
        إنشاء ألبوم جديد
    </a>
</div>

<div class="card card-admin">
    <div class="card-body">
        @if($albums->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-admin">
                    <tr>
                        <th>الصورة</th>
                        <th>اسم الألبوم</th>
                        <th>الفنان</th>
                        <th>النوع</th>
                        <th>سنة الإصدار</th>
                        <th>عدد الأغاني</th>
                        <th>الحالة</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($albums as $album)
                    <tr>
                        <td>
                            @if($album->image)
                            <img src="{{ asset('storage/' . $album->image) }}"
                                alt="{{ $album->name }}"
                                class="rounded"
                                style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="fas fa-music text-muted"></i>
                            </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                <strong>{{ $album->name }}</strong>
                                @if($album->is_featured)
                                <span class="badge bg-warning text-dark ms-1">مميز</span>
                                @endif
                            </div>
                            @if($album->description)
                            <small class="text-muted">{{ Str::limit($album->description, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $album->artist ?? 'عبد العزيز ناصر' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $album->type_arabic }}</span>
                        </td>
                        <td>{{ $album->release_year ?? 'غير محدد' }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $album->songs_count ?? $album->songs->count() }}</span>
                        </td>
                        <td>
                            @if($album->is_active)
                            <span class="badge bg-success">نشط</span>
                            @else
                            <span class="badge bg-danger">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.albums.show', $album) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.albums.songs.index', $album) }}"
                                    class="btn btn-sm btn-outline-info"
                                    title="الأغاني">
                                    <i class="fas fa-music"></i>
                                </a>
                                <a href="{{ route('admin.albums.edit', $album) }}"
                                    class="btn btn-sm btn-outline-warning"
                                    title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="deleteAlbum({{ $album->id }})"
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
        <div class="d-flex justify-content-center mt-4">
            {{ $albums->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-compact-disc fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">لا توجد ألبومات</h5>
            <p class="text-muted">ابدأ بإنشاء ألبوم جديد</p>
            <a href="{{ route('admin.albums.create') }}" class="btn btn-admin">
                <i class="fas fa-plus me-2"></i>
                إنشاء ألبوم جديد
            </a>
        </div>
        @endif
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
                <p>هل أنت متأكد من حذف هذا الألبوم؟ هذا الإجراء لا يمكن التراجع عنه.</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    سيتم حذف جميع الأغاني المرتبطة بهذا الألبوم أيضاً
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>
                        حذف الألبوم
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function deleteAlbum(albumId) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/admin/albums/${albumId}`;

        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
</script>
@endsection