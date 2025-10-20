@extends('layouts.admin')

@section('title', 'لوحة التحكم - الموسيقار عبد العزيز ناصر')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <div>
        <h1 class="mb-1 text-dark">مرحباً بك في لوحة التحكم</h1>
        <p class="text-muted mb-0">إدارة محتوى موقع الموسيقار عبد العزيز ناصر</p>
    </div>
    <div class="text-end">
        <span class="text-muted d-block">التاريخ: {{ now()->format('Y/m/d') }}</span>
        <span class="text-muted d-block">الوقت: <span id="current-time">{{ now()->format('H:i') }}</span></span>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card card-admin text-center h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center p-4">
                <div class="icon-wrapper mb-3">
                    <i class="fas fa-music fa-3x" style="color: #8b0000;"></i>
                </div>
                <h2 class="mb-2 fw-bold" style="color: #8b0000;">{{ $stats['albums'] ?? 0 }}</h2>
                <p class="card-text mb-0 text-muted">الألبومات</p>
                <small class="text-success mt-1">
                    <i class="fas fa-arrow-up"></i> نشط
                </small>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.albums.index') }}" class="btn btn-sm btn-outline-primary w-100">إدارة الألبومات</a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card card-admin text-center h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center p-4">
                <div class="icon-wrapper mb-3">
                    <i class="fas fa-newspaper fa-3x" style="color: #b8860b;"></i>
                </div>
                <h2 class="mb-2 fw-bold" style="color: #b8860b;">{{ $stats['journalism'] ?? 0 }}</h2>
                <p class="card-text mb-0 text-muted">المقالات الصحفية</p>
                <small class="text-warning mt-1">
                    <i class="fas fa-pen"></i> محدثة
                </small>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.journalism.index') }}" class="btn btn-sm btn-outline-warning w-100">إدارة المقالات</a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card card-admin text-center h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center p-4">
                <div class="icon-wrapper mb-3">
                    <i class="fas fa-paperclip fa-3x" style="color: #6c757d;"></i>
                </div>
                <h2 class="mb-2 fw-bold" style="color: #6c757d;">{{ $stats['attachments'] ?? 0 }}</h2>
                <p class="card-text mb-0 text-muted">المرفقات</p>
                <small class="text-info mt-1">
                    <i class="fas fa-file"></i> متنوعة
                </small>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.attachments.index') }}" class="btn btn-sm btn-outline-secondary w-100">إدارة المرفقات</a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card card-admin text-center h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center p-4">
                <div class="icon-wrapper mb-3">
                    <i class="fas fa-users fa-3x" style="color: #20c997;"></i>
                </div>
                <h2 class="mb-2 fw-bold" style="color: #20c997;" id="guests-count">{{ $stats['guests'] ?? 0 }}</h2>
                <p class="card-text mb-0 text-muted">رسائل الزوار</p>
                @if(isset($stats['unread_messages']) && $stats['unread_messages'] > 0)
                <span class="badge bg-danger mt-1 pulse" id="unread-badge">{{ $stats['unread_messages'] }} غير مقروءة</span>
                @else
                <small class="text-success mt-1" id="read-status">
                    <i class="fas fa-check"></i> مقروءة
                </small>
                @endif
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.guests.index') }}" class="btn btn-sm btn-outline-success w-100">إدارة الرسائل</a>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row">
    <!-- Recent Albums Section -->
    <div class="col-lg-8">
        <div class="card card-admin border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-music me-2" style="color: #8b0000;"></i>
                        الألبومات الحديثة
                    </h5>
                    <a href="{{ route('admin.albums.create') }}" class="btn btn-sm btn-admin">
                        <i class="fas fa-plus me-1"></i>إضافة ألبوم
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if(isset($recentAlbums) && $recentAlbums->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-admin">
                            <tr>
                                <th class="px-4 py-3">الغلاف</th>
                                <th class="py-3">اسم الألبوم</th>
                                <th class="py-3">النوع</th>
                                <th class="py-3">عدد الأغاني</th>
                                <th class="py-3">تاريخ الإضافة</th>
                                <th class="py-3">الحالة</th>
                                <th class="py-3 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAlbums as $album)
                            <tr class="align-middle">
                                <td class="px-4">
                                    <div class="album-cover-mini">
                                        @if($album->cover_image)
                                        <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->name }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-music text-muted"></i>
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong class="text-dark">{{ $album->name }}</strong>
                                        @if($album->artist)
                                        <br><small class="text-muted">{{ $album->artist }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill">{{ $album->type_arabic ?? $album->type }}</span>
                                </td>
                                <td>
                                    <span class="text-primary fw-bold">{{ $album->songs_count ?? 0 }}</span>
                                    <small class="text-muted">أغنية</small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $album->created_at ? $album->created_at->format('Y/m/d') : 'غير محدد' }}
                                    </small>
                                </td>
                                <td>
                                    @if($album->is_active ?? true)
                                    <span class="badge bg-success rounded-pill">نشط</span>
                                    @else
                                    <span class="badge bg-warning rounded-pill">معطل</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.albums.show', $album->id) }}" class="btn btn-outline-primary" data-bs-toggle="tooltip" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.albums.edit', $album->id) }}" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-light">
                    <div class="text-center">
                        <a href="{{ route('admin.albums.index') }}" class="btn btn-admin">
                            <i class="fas fa-list me-2"></i>عرض جميع الألبومات ({{ $stats['albums'] ?? 0 }})
                        </a>
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-music fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted mb-3">لا توجد ألبومات حتى الآن</h5>
                        <p class="text-muted mb-4">ابدأ بإضافة أول ألبوم لعرضه هنا</p>
                        <a href="{{ route('admin.albums.create') }}" class="btn btn-admin btn-lg">
                            <i class="fas fa-plus me-2"></i>إضافة أول ألبوم
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Journalism Section -->
        @if(isset($recentJournalism) && $recentJournalism->count() > 0)
        <div class="card card-admin border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-newspaper me-2" style="color: #b8860b;"></i>
                        المقالات الصحفية الحديثة
                    </h5>
                    <a href="{{ route('admin.journalism.create') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-plus me-1"></i>إضافة مقال
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($recentJournalism as $article)
                    <div class="col-md-4 mb-3">
                        <div class="article-card p-3 border rounded h-100">
                            <h6 class="fw-bold text-dark mb-2">{{ $article->newspaper }}</h6>
                            <p class="text-muted small mb-2">{{ Str::limit($article->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    {{ $article->created_at ? $article->created_at->format('Y/m/d') : 'غير محدد' }}
                                </small>
                                <a href="{{ route('admin.journalism.edit', $article->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center">
                    <a href="{{ route('admin.journalism.index') }}" class="btn btn-outline-warning">
                        <i class="fas fa-list me-2"></i>عرض جميع المقالات
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar Content -->
    <div class="col-lg-4">
        <!-- Recent Messages -->
        <div class="card card-admin border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-comments me-2" style="color: #20c997;"></i>
                        رسائل الزوار الحديثة
                    </h5>
                    @if(isset($stats['unread_messages']) && $stats['unread_messages'] > 0)
                    <span class="badge bg-danger pulse">{{ $stats['unread_messages'] }}</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if(isset($recentGuests) && $recentGuests->count() > 0)
                <div class="messages-container" style="max-height: 350px; overflow-y: auto;">
                    @foreach($recentGuests as $guest)
                    <div class="message-item p-3 rounded mb-2 {{ !$guest->is_read ? 'bg-light border-start border-warning border-3' : '' }}">
                        <div class="d-flex align-items-start">
                            <div class="avatar-circle me-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="mb-0 fw-bold text-dark">{{ $guest->name }}</h6>
                                    @if(!$guest->is_read)
                                    <span class="badge bg-warning text-dark" style="font-size: 0.7rem;">جديدة</span>
                                    @endif
                                </div>
                                @if($guest->email)
                                <small class="text-muted d-block mb-1">
                                    <i class="fas fa-envelope me-1"></i>{{ $guest->email }}
                                </small>
                                @endif
                                @if($guest->country)
                                <small class="text-muted d-block mb-1">
                                    <i class="fas fa-globe me-1"></i>{{ $guest->country }}
                                </small>
                                @endif
                                <p class="mb-2 text-muted small">{{ Str::limit($guest->comment, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $guest->created_at ? $guest->created_at->diffForHumans() : 'منذ فترة' }}
                                    </small>
                                    <div>
                                        <a href="{{ route('admin.guests.show', $guest->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="عرض الرسالة">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(!$guest->is_read)
                                        <button type="button"
                                            class="btn btn-sm btn-outline-success ms-1"
                                            onclick="markAsRead({{ $guest->id }})"
                                            title="وضع علامة مقروء">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center mt-3">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('admin.guests.index') }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-list me-1"></i>جميع الرسائل
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('admin.guests.index', ['status' => 'unread']) }}" class="btn btn-outline-warning btn-sm w-100">
                                <i class="fas fa-envelope me-1"></i>غير مقروءة
                            </a>
                        </div>
                    </div>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted mb-2">لا توجد رسائل حتى الآن</h6>
                    <p class="text-muted small mb-0">سيتم عرض رسائل الزوار الجديدة هنا</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card card-admin border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-bolt me-2" style="color: #ffc107;"></i>
                    إجراءات سريعة
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.albums.create') }}" class="btn btn-admin">
                        <i class="fas fa-plus me-2"></i>إضافة ألبوم جديد
                    </a>
                    <a href="{{ route('admin.journalism.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-newspaper me-2"></i>إضافة مقال صحفي
                    </a>
                    <a href="{{ route('admin.attachments.create') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-paperclip me-2"></i>رفع مرفق جديد
                    </a>
                    <a href="{{ route('admin.guests.index') }}" class="btn btn-outline-info">
                        <i class="fas fa-comments me-2"></i>إدارة رسائل الزوار
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-success">
                        <i class="fas fa-external-link-alt me-2"></i>زيارة الموقع
                    </a>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="card card-admin border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-server me-2" style="color: #17a2b8;"></i>
                    حالة النظام
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-12 mb-3">
                        <div class="status-indicator">
                            <div class="status-light bg-success rounded-circle mx-auto mb-2" style="width: 12px; height: 12px;"></div>
                            <h6 class="text-success mb-0">النظام يعمل بشكل طبيعي</h6>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="system-stats">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">إجمالي المحتوى:</span>
                        <strong>{{ ($stats['albums'] ?? 0) + ($stats['journalism'] ?? 0) + ($stats['attachments'] ?? 0) + ($stats['guests'] ?? 0) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">رسائل جديدة:</span>
                        <strong class="{{ isset($stats['unread_messages']) && $stats['unread_messages'] > 0 ? 'text-warning' : 'text-success' }}" id="system-unread">
                            {{ $stats['unread_messages'] ?? 0 }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">آخر تحديث:</span>
                        <strong id="last-update">{{ now()->format('H:i') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">النسخة:</span>
                        <strong>v2.1.0</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Attachments (if available) -->
        @if(isset($recentAttachments) && $recentAttachments->count() > 0)
        <div class="card card-admin border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-paperclip me-2" style="color: #6c757d;"></i>
                    المرفقات الحديثة
                </h5>
            </div>
            <div class="card-body">
                @foreach($recentAttachments as $attachment)
                <div class="d-flex align-items-center mb-2">
                    <div class="me-3">
                        @if($attachment->type === 'image')
                        <i class="fas fa-image text-primary"></i>
                        @else
                        <i class="fas fa-video text-info"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">{{ Str::limit($attachment->title, 30) }}</h6>
                        <small class="text-muted">{{ $attachment->formatted_file_size }}</small>
                    </div>
                    <a href="{{ route('admin.attachments.show', $attachment->id) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
                @endforeach
                <div class="text-center mt-3">
                    <a href="{{ route('admin.attachments.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-list me-2"></i>عرض جميع المرفقات
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Hidden Forms for Quick Actions -->
@if(isset($recentGuests))
@foreach($recentGuests as $guest)
<form id="read-form-{{ $guest->id }}"
    action="{{ route('admin.guests.markAsRead', $guest) }}"
    method="POST"
    style="display: none;">
    @csrf
</form>
@endforeach
@endif

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Update current time every minute
        setInterval(updateTime, 60000);

        // Update dashboard statistics every 2 minutes
        setInterval(updateDashboardStats, 120000);

        // Add hover effects to cards
        document.querySelectorAll('.card-admin').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.transition = 'transform 0.3s ease';
                this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
            });
        });
    });

    // Helper functions
    function markAsRead(id) {
        document.getElementById('read-form-' + id).submit();
    }

    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('ar-EG', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
        document.getElementById('current-time').textContent = timeString;
        document.getElementById('last-update').textContent = timeString;
    }

    function updateDashboardStats() {
        fetch('{{ route("admin.dashboard.stats") }}')
            .then(response => response.json())
            .then(data => {
                // Update guests count
                document.getElementById('guests-count').textContent = data.guests;

                // Update unread messages
                const unreadBadge = document.getElementById('unread-badge');
                const readStatus = document.getElementById('read-status');
                const systemUnread = document.getElementById('system-unread');

                if (data.unread_messages > 0) {
                    if (unreadBadge) {
                        unreadBadge.textContent = data.unread_messages + ' غير مقروءة';
                    }
                    if (readStatus) {
                        readStatus.style.display = 'none';
                    }
                    if (systemUnread) {
                        systemUnread.textContent = data.unread_messages;
                        systemUnread.className = 'text-warning';
                    }
                } else {
                    if (unreadBadge) {
                        unreadBadge.style.display = 'none';
                    }
                    if (readStatus) {
                        readStatus.style.display = 'block';
                    }
                    if (systemUnread) {
                        systemUnread.textContent = '0';
                        systemUnread.className = 'text-success';
                    }
                }
            })
            .catch(error => console.error('Error updating dashboard stats:', error));
    }

    // Notification sound for new messages (optional)
    function playNotificationSound() {
        // You can add a notification sound here
        // const audio = new Audio('/sounds/notification.mp3');
        // audio.play();
    }
</script>

<style>
    .pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
        }
    }

    .message-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .message-item:hover {
        background-color: #f8f9fa !important;
        transform: translateX(-5px);
    }

    .empty-state {
        padding: 40px 20px;
    }

    .icon-wrapper {
        transition: transform 0.3s ease;
    }

    .card-admin:hover .icon-wrapper {
        transform: scale(1.1);
    }

    .status-light {
        animation: blink 2s infinite;
    }

    @keyframes blink {

        0%,
        50% {
            opacity: 1;
        }

        51%,
        100% {
            opacity: 0.3;
        }
    }

    .article-card {
        transition: all 0.3s ease;
    }

    .article-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .messages-container::-webkit-scrollbar {
        width: 6px;
    }

    .messages-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .messages-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }

    .messages-container::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
@endsection