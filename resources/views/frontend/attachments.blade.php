@extends('layouts.frontend')

@section('title', $title)

@section('additional-styles')
<style>
    /* Custom styles specific to attachments page */
    .hero-section {
        background: linear-gradient(135deg, #880202 0%, #B22222 100%);
        color: white;
        padding: 4rem 0 2rem;
        margin-bottom: 3rem;
        position: relative;
        border-radius: 0 0 20px 20px;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="heroPattern" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,215,0,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23heroPattern)"/></svg>');
        pointer-events: none;
    }

    .hero-section h1 {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 1rem;
        color: #DAA520;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .hero-section p {
        font-size: 1.2rem;
        opacity: 0.9;
        color: #f5e6d3;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
    }

    .filter-tabs {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        padding: 1rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: 3px solid #b8860b;
    }

    .filter-tabs .nav-link {
        border: none;
        border-radius: 25px;
        margin: 0 0.25rem;
        padding: 0.75rem 1.5rem;
        color: #6c757d;
        font-weight: 600;
        transition: all 0.3s ease;
        background: #f8f9fa;
        border: 2px solid transparent;
    }

    .filter-tabs .nav-link:hover {
        background: #880202;
        color: #DAA520;
        border-color: #DAA520;
    }

    .filter-tabs .nav-link.active {
        background: linear-gradient(135deg, #880202 0%, #B22222 100%);
        color: #DAA520;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(136, 2, 2, 0.4);
        border: 2px solid #DAA520;
    }

    .search-section {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: 3px solid #b8860b;
    }

    .search-form {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .search-input {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 2px solid #b8860b;
        border-radius: 25px;
        font-size: 1rem;
    }

    .search-input:focus {
        outline: none;
        border-color: #880202;
        box-shadow: 0 0 0 0.2rem rgba(136, 2, 2, 0.25);
    }

    .search-btn {
        background: linear-gradient(135deg, #880202 0%, #B22222 100%);
        border: 2px solid #DAA520;
        color: #f5e6d3;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .search-btn:hover {
        background: #DAA520;
        color: #880202;
        border-color: #880202;
    }

    .attachment-card {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid #b8860b;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }

    .attachment-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(184, 134, 11, 0.2);
        border-color: #880202;
    }

    .attachment-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .attachment-card:hover .attachment-image {
        transform: scale(1.05);
    }

    .attachment-video {
        width: 100%;
        height: 250px;
        border-radius: 15px 15px 0 0;
    }

    .youtube-embed {
        width: 100%;
        height: 250px;
        border-radius: 15px 15px 0 0;
        border: none;
    }

    .youtube-thumbnail {
        width: 100%;
        height: 250px;
        object-fit: cover;
        cursor: pointer;
        position: relative;
        transition: transform 0.3s ease;
    }

    .youtube-play-btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 68px;
        height: 48px;
        background: rgba(0, 0, 0, 0.8);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 24px;
        transition: all 0.3s ease;
    }

    .youtube-play-btn:hover {
        background: rgba(255, 0, 0, 0.9);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .video-play-btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 68px;
        height: 48px;
        background: rgba(0, 0, 0, 0.8);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 24px;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
    }

    .video-play-btn:hover {
        background: rgba(136, 2, 2, 0.9);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .video-thumbnail {
        width: 100%;
        height: 250px;
        object-fit: cover;
        cursor: pointer;
        position: relative;
        transition: transform 0.3s ease;
    }

    .card-body {
        padding: 1.5rem;
    }

    .attachment-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #880202;
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }

    .attachment-description {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .attachment-date {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .btn-view {
        background: linear-gradient(135deg, #880202 0%, #B22222 100%);
        border: 2px solid #DAA520;
        color: #f5e6d3;
        padding: 0.5rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-view:hover {
        background: #DAA520;
        color: #880202;
        border: 2px solid #880202;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(218, 165, 32, 0.4);
        text-decoration: none;
    }

    .youtube-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255, 0, 0, 0.9);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: bold;
    }

    .video-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(136, 2, 2, 0.9);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: bold;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #6c757d;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        border: 3px solid #b8860b;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
        color: #880202;
    }

    .pagination {
        justify-content: center;
        margin-top: 3rem;
    }

    .pagination .page-link {
        border: 2px solid #b8860b;
        color: #880202;
        padding: 0.75rem 1rem;
        margin: 0 0.25rem;
        border-radius: 25px;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .pagination .page-link:hover {
        background-color: #880202;
        color: #DAA520;
        border-color: #880202;
        transform: translateY(-2px);
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #880202 0%, #B22222 100%);
        color: #DAA520;
        border: 2px solid #DAA520;
    }

    .modal-content {
        border-radius: 15px;
        overflow: hidden;
        border: 3px solid #b8860b;
    }

    .modal-header {
        background: linear-gradient(135deg, #880202 0%, #B22222 100%);
        color: #DAA520;
        border: none;
    }

    .modal-image {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .stats-section {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: 3px solid #b8860b;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: #880202;
        display: block;
    }

    .stat-label {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 600;
    }

    /* Video.js Custom Styling */
    .video-js {
        border-radius: 15px 15px 0 0;
        width: 100%;
        height: 100%;
    }

    .video-js .vjs-big-play-button {
        background-color: rgba(136, 2, 2, 0.9);
        border-color: #DAA520;
        border-radius: 50%;
        width: 2em;
        height: 2em;
        line-height: 2em;
        font-size: 2.5em;
    }

    .video-js .vjs-big-play-button:hover {
        background-color: rgba(218, 165, 32, 0.9);
        border-color: #880202;
    }

    .video-js .vjs-control-bar {
        background: linear-gradient(135deg, rgba(136, 2, 2, 0.8) 0%, rgba(178, 34, 34, 0.8) 100%);
    }

    .video-js .vjs-progress-control .vjs-progress-holder .vjs-play-progress {
        background-color: #DAA520;
    }

    /* Modal video player */
    .modal-video-player {
        width: 100%;
        height: 500px;
        background: #000;
        border-radius: 10px;
        overflow: hidden;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2rem;
        }

        .hero-section p {
            font-size: 1rem;
        }

        .attachment-image,
        .attachment-video,
        .youtube-embed,
        .youtube-thumbnail,
        .video-thumbnail {
            height: 200px;
        }

        .filter-tabs .nav-link {
            margin: 0.25rem 0;
            width: 100%;
            text-align: center;
        }

        .search-form {
            flex-direction: column;
        }

        .search-input {
            width: 100%;
        }

        .modal-video-player {
            height: 300px;
        }
    }

    /* Animation */
    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- Video.js CSS -->
<link href="https://vjs.zencdn.net/8.6.1/video-js.css" rel="stylesheet">
@endsection

@section('header-content')
<div class="customCssMainWrapper">
    <!-- Central circular hero element -->
    <div class="customCssHeroCircle">
        <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
    </div>

    <a href="{{ route('art-works.national') }}" class="customCssNavButton customCssBtnTop">الاعمال الوطنية</a>
    <a href="{{ route('art-works.heritage') }}" class="customCssNavButton customCssBtnRight">الاعمال التراثية</a>
    <a href="{{ route('art-works.emotional') }}" class="customCssNavButton customCssBtnBottomRight">الاعمال العاطفية</a>
    <a href="{{ route('art-works.kids') }}" class="customCssNavButton customCssBtnBottomLeft">اغاني اطفال</a>
    <a href="{{ route('art-works.patriotic') }}" class="customCssNavButton customCssBtnLeft">الاعمال القومية</a>
</div>
@endsection

@section('content')
<!-- Stats Section -->
@if($attachments->total() > 0)
<div class="stats-section fade-in">
    <div class="row">
        <div class="col-md-4">
            <div class="stat-item">
                <span class="stat-number">{{ $attachments->total() }}</span>
                <span class="stat-label">إجمالي {{ $title }}</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-item">
                <span class="stat-number">{{ $attachments->currentPage() }}</span>
                <span class="stat-label">الصفحة الحالية</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-item">
                <span class="stat-number">{{ $attachments->lastPage() }}</span>
                <span class="stat-label">إجمالي الصفحات</span>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Attachments Grid -->
@if($attachments->count() > 0)
<div class="row">
    @foreach($attachments as $attachment)
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="attachment-card fade-in">
            @if($type === 'images')
            <!-- Display Image -->
            <img src="{{ asset('storage/' . $attachment->file_path) }}"
                alt="{{ $attachment->title ?: 'صورة' }}"
                class="attachment-image"
                data-bs-toggle="modal"
                data-bs-target="#imageModal{{ $attachment->id }}"
                style="cursor: pointer;"
                loading="lazy"
                onerror="this.src='{{ asset('images/placeholder-image.png') }}'; this.onerror=null;">
            @else
            {{-- Handle YouTube videos --}}
            @if($attachment->is_youtube)
            <div class="position-relative">
                <img src="{{ $attachment->youtube_thumbnail }}"
                    alt="{{ $attachment->title ?: 'فيديو YouTube' }}"
                    class="youtube-thumbnail"
                    onclick="playYouTubeVideo('{{ $attachment->id }}', '{{ $attachment->youtube_id }}')"
                    loading="lazy"
                    onerror="this.src='{{ asset('images/placeholder-video.png') }}'; this.onerror=null;">
                <div class="youtube-play-btn">
                    <i class="fab fa-youtube"></i>
                </div>
                <span class="youtube-badge">YouTube</span>
            </div>
            @else
            {{-- Handle uploaded video files --}}
            <div class="position-relative">
                <video class="video-thumbnail" preload="metadata"
                    onclick="playUploadedVideo('{{ $attachment->id }}', '{{ asset('storage/' . $attachment->file_path) }}')"
                    style="cursor: pointer;">
                    <source src="{{ asset('storage/' . $attachment->file_path) }}#t=1" type="video/mp4">
                    <source src="{{ asset('storage/' . $attachment->file_path) }}#t=1" type="video/webm">
                    <source src="{{ asset('storage/' . $attachment->file_path) }}#t=1" type="video/ogg">
                </video>
                <button class="video-play-btn"
                    onclick="playUploadedVideo('{{ $attachment->id }}', '{{ asset('storage/' . $attachment->file_path) }}')">
                    <i class="fas fa-play"></i>
                </button>
                <span class="video-badge">فيديو</span>
            </div>
            @endif
            @endif

            <div class="card-body">
                <h5 class="attachment-title">{{ $attachment->title ?: 'بدون عنوان' }}</h5>

                @if($attachment->description)
                <p class="attachment-description">{{ Str::limit($attachment->description, 100) }}</p>
                @endif

                <p class="attachment-date">
                    <i class="fas fa-calendar-alt me-1"></i>
                    {{ $attachment->created_at->format('d/m/Y') }}
                    <span class="ms-2">
                        <i class="fas fa-clock me-1"></i>
                        {{ $attachment->created_at->format('h:i A') }}
                    </span>
                </p>

                <div class="d-flex justify-content-between align-items-center">
                    @if($type === 'images')
                    <button class="btn btn-view"
                        data-bs-toggle="modal"
                        data-bs-target="#imageModal{{ $attachment->id }}">
                        <i class="fas fa-eye me-1"></i>
                        عرض
                    </button>
                    @else
                    @if($attachment->is_youtube)
                    <button class="btn btn-view"
                        onclick="playYouTubeVideo('{{ $attachment->id }}', '{{ $attachment->youtube_id }}')">
                        <i class="fab fa-youtube me-1"></i>
                        مشاهدة
                    </button>
                    @else
                    <button class="btn btn-view"
                        onclick="playUploadedVideo('{{ $attachment->id }}', '{{ asset('storage/' . $attachment->file_path) }}')">
                        <i class="fas fa-play me-1"></i>
                        تشغيل
                    </button>
                    @endif
                    @endif

                    <div class="d-flex align-items-center">
                        @if($attachment->is_youtube)
                        <small class="text-muted">
                            <i class="fab fa-youtube me-1 text-danger"></i>
                            YouTube
                        </small>
                        @else
                        <small class="text-muted">
                            <i class="fas fa-file me-1"></i>
                            {{ $type === 'images' ? 'صورة' : 'فيديو' }}
                        </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($type === 'images')
    <!-- Image Modal -->
    <div class="modal fade" id="imageModal{{ $attachment->id }}" tabindex="-1"
        aria-labelledby="imageModalLabel{{ $attachment->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel{{ $attachment->id }}">
                        {{ $attachment->title ?: 'صورة' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('storage/' . $attachment->file_path) }}"
                        alt="{{ $attachment->title ?: 'صورة' }}"
                        class="modal-image">

                    @if($attachment->description)
                    <div class="mt-3">
                        <p class="text-muted">{{ $attachment->description }}</p>
                    </div>
                    @endif

                    <div class="mt-3">
                        <p class="text-muted mb-2">
                            <i class="fas fa-calendar-alt me-1"></i>
                            تاريخ الرفع: {{ $attachment->created_at->format('d/m/Y h:i A') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endforeach
</div>

<!-- Video Player Modal -->
<div class="modal fade" id="videoPlayerModal" tabindex="-1" aria-labelledby="videoPlayerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoPlayerModalLabel">مشغل الفيديو</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-0">
                <div id="videoPlayerContainer" class="modal-video-player">
                    <!-- Video player will be inserted here -->
                </div>
                <div id="videoDescription" class="p-3" style="display: none;">
                    <p class="text-muted mb-0" id="videoDescriptionText"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $attachments->appends(request()->query())->links() }}
</div>
@else
<!-- Empty State -->
<div class="empty-state fade-in">
    <i class="fas {{ $type === 'videos' ? 'fa-video' : 'fa-images' }}"></i>
    @if(request('q'))
    <h3>لا توجد نتائج</h3>
    <p>لم يتم العثور على أي {{ $title }} تطابق كلمة البحث "{{ request('q') }}"</p>
    <div class="mt-3">
        <a href="{{ $type === 'videos' ? route('attachments.videos') : route('attachments.images') }}"
            class="btn btn-view">
            <i class="fas fa-list me-1"></i>
            عرض جميع {{ $title }}
        </a>
    </div>
    @else
    <h3>لا توجد {{ $title }} متاحة</h3>
    <p>لم يتم رفع أي {{ $title }} حتى الآن. تحقق مرة أخرى لاحقاً.</p>
    <div class="mt-3">
        <a href="{{ url('/') }}" class="btn btn-view">
            <i class="fas fa-home me-1"></i>
            العودة للرئيسية
        </a>
    </div>
    @endif
</div>
@endif
@endsection

@section('scripts')
<!-- Video.js JavaScript -->
<script src="https://vjs.zencdn.net/8.6.1/video.min.js"></script>

<script>
    // Global variables
    let currentPlayer = null;
    let videoModal = null;

    // Custom JavaScript for attachments page
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize video modal
        videoModal = new bootstrap.Modal(document.getElementById('videoPlayerModal'));

        // Add fade-in animation to cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.attachment-card').forEach(card => {
            observer.observe(card);
        });

        // Clean up video player when modal is closed
        document.getElementById('videoPlayerModal').addEventListener('hidden.bs.modal', function() {
            if (currentPlayer) {
                if (typeof currentPlayer.dispose === 'function') {
                    currentPlayer.dispose();
                }
                currentPlayer = null;
            }
            document.getElementById('videoPlayerContainer').innerHTML = '';
            document.getElementById('videoDescription').style.display = 'none';
        });
    });

    // Function to play YouTube video
    function playYouTubeVideo(attachmentId, videoId) {
        // Find attachment data
        const attachmentCard = document.querySelector(`[onclick*="${attachmentId}"]`).closest('.attachment-card');
        const title = attachmentCard.querySelector('.attachment-title').textContent;
        const description = attachmentCard.querySelector('.attachment-description')?.textContent || '';

        // Set modal title
        document.getElementById('videoPlayerModalLabel').textContent = title;

        // Create YouTube iframe with autoplay
        const iframe = `
            <iframe width="100%" height="100%" 
                    src="https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen
                    style="border-radius: 10px;">
            </iframe>
        `;

        document.getElementById('videoPlayerContainer').innerHTML = iframe;

        // Show description if available
        if (description) {
            document.getElementById('videoDescriptionText').textContent = description;
            document.getElementById('videoDescription').style.display = 'block';
        }

        // Show modal
        videoModal.show();
    }

    // Function to play uploaded video
    function playUploadedVideo(attachmentId, videoUrl) {
        // Find attachment data
        const attachmentCard = document.querySelector(`[onclick*="${attachmentId}"]`).closest('.attachment-card');
        const title = attachmentCard.querySelector('.attachment-title').textContent;
        const description = attachmentCard.querySelector('.attachment-description')?.textContent || '';

        // Set modal title
        document.getElementById('videoPlayerModalLabel').textContent = title;

        // Create video element with Video.js
        const videoElement = `
            <video
                id="videoPlayer"
                class="video-js vjs-default-skin vjs-big-play-centered"
                controls
                preload="auto"
                width="100%"
                height="100%"
                data-setup='{"fluid": true, "responsive": true, "autoplay": true}'>
                <source src="${videoUrl}" type="video/mp4">
                <source src="${videoUrl}" type="video/webm">
                <source src="${videoUrl}" type="video/ogg">
                <p class="vjs-no-js">
                    لتشغيل هذا الفيديو، يرجى تفعيل JavaScript و
                    <a href="https://videojs.com/html5-video-support/" target="_blank">
                        ترقية متصفحك
                    </a>.
                </p>
            </video>
        `;

        document.getElementById('videoPlayerContainer').innerHTML = videoElement;

        // Initialize Video.js player
        try {
            currentPlayer = videojs('videoPlayer', {
                controls: true,
                fluid: true,
                responsive: true,
                autoplay: true,
                playbackRates: [0.5, 1, 1.25, 1.5, 2],
                language: 'ar'
            });

            // Handle errors gracefully
            currentPlayer.on('error', function() {
                console.error('Video playback error');
                // Try HTML5 video as fallback
                document.getElementById('videoPlayerContainer').innerHTML = `
                    <video controls autoplay style="width: 100%; height: 100%;">
                        <source src="${videoUrl}" type="video/mp4">
                        <source src="${videoUrl}" type="video/webm">
                        Your browser does not support the video tag.
                    </video>
                `;
            });

        } catch (error) {
            console.error('Error initializing video player:', error);
            // Fallback to HTML5 video
            document.getElementById('videoPlayerContainer').innerHTML = `
                <video controls autoplay style="width: 100%; height: 100%;">
                    <source src="${videoUrl}" type="video/mp4">
                    <source src="${videoUrl}" type="video/webm">
                    Your browser does not support the video tag.
                </video>
            `;
        }

        // Show description if available
        if (description) {
            document.getElementById('videoDescriptionText').textContent = description;
            document.getElementById('videoDescription').style.display = 'block';
        }

        // Show modal
        videoModal.show();
    }

    // Generate video thumbnail on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Generate thumbnails for video elements
        document.querySelectorAll('.video-thumbnail').forEach(video => {
            video.addEventListener('loadeddata', function() {
                // Set current time to 1 second to get a better thumbnail
                this.currentTime = 1;
            });
        });
    });
</script>
@endsection