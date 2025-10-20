@extends('layouts.frontend')

@section('title', $title . ' - الموسيقار عبد العزيز ناصر')

@section('additional-styles')
<style>
    .custom-btn {
        background-color: #750101;
        color: white;
        border: 1px solid #750101;
    }

    .custom-btn:hover {
        background-color: #5a0000;
        /* slightly darker for hover */
    }

    /* Make content section larger */
    .content-section {
        padding: 50px 40px !important;
        font-size: 20px !important;
        line-height: 1.9 !important;
    }

    /* Larger filter buttons */
    .btn-group .btn {
        font-size: 22px !important;
        padding: 18px 35px !important;
        font-weight: 600;
        border-radius: 30px !important;
        margin: 0 8px;
        transition: all 0.3s ease;
    }

    .btn-group {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Larger cards */
    .card {
        padding: 20px !important;
        margin-bottom: 25px !important;
        border-radius: 20px !important;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    }

    .card-body {
        padding: 30px !important;
    }

    /* Larger article images */
    .article-image {
        max-height: 120px !important;
        max-width: 150px !important;
        object-fit: cover;
        border-radius: 15px !important;
    }

    /* Larger newspaper icon */
    .fa-newspaper {
        font-size: 5rem !important;
    }

    /* Larger badges */
    .badge {
        font-size: 18px !important;
        padding: 10px 20px !important;
        border-radius: 20px !important;
        font-weight: 600 !important;
    }

    /* Larger article titles */
    .card-title {
        font-size: 28px !important;
        font-weight: 700 !important;
        margin-bottom: 15px !important;
        color: #8b0000 !important;
    }

    /* Larger article text */
    .card-text {
        font-size: 20px !important;
        line-height: 1.8 !important;
        color: #666 !important;
    }

    /* Larger date text */
    .text-muted {
        font-size: 18px !important;
    }

    /* Larger view button */
    .btn-view-article {
        font-size: 20px !important;
        padding: 14px 32px !important;
        border-radius: 25px !important;
        font-weight: 600 !important;
        background: linear-gradient(135deg, #880202 0%, #B22222 100%) !important;
        color: #f5e6d3 !important;
        border: 2px solid #DAA520 !important;
        transition: all 0.3s ease;
    }

    .btn-view-article:hover {
        background: linear-gradient(135deg, #DAA520 0%, #FFD700 100%) !important;
        color: #880202 !important;
        border-color: #880202 !important;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(218, 165, 32, 0.4);
    }

    /* Larger alert */
    .alert {
        font-size: 22px !important;
        padding: 25px !important;
        border-radius: 20px !important;
    }

    .alert i {
        font-size: 28px !important;
        margin-right: 15px !important;
    }

    /* Larger modal */
    .modal-lg {
        max-width: 900px !important;
    }

    .modal-header {
        padding: 25px !important;
    }

    .modal-title {
        font-size: 28px !important;
        font-weight: 700 !important;
    }

    .modal-body {
        padding: 35px !important;
        font-size: 20px !important;
    }

    #articleTitle {
        font-size: 32px !important;
        font-weight: 700 !important;
        margin-bottom: 25px !important;
    }

    #articleContent {
        font-size: 22px !important;
        line-height: 2 !important;
    }

    #articleDate {
        font-size: 20px !important;
        margin-top: 20px !important;
    }

    .modal-footer {
        padding: 20px 35px !important;
    }

    .modal-footer .btn {
        font-size: 20px !important;
        padding: 12px 30px !important;
    }

    /* Larger pagination */
    .pagination {
        margin-top: 40px !important;
    }

    .pagination .page-link {
        font-size: 20px !important;
        padding: 15px 20px !important;
        margin: 0 5px !important;
        border-radius: 15px !important;
        font-weight: 600 !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .content-section {
            padding: 30px 20px !important;
        }

        .btn-group .btn {
            font-size: 18px !important;
            padding: 14px 25px !important;
            margin: 5px;
        }

        .card-title {
            font-size: 22px !important;
        }

        .card-text {
            font-size: 18px !important;
        }

        .card-body {
            padding: 20px !important;
        }

        .btn-view-article {
            font-size: 16px !important;
            padding: 10px 20px !important;
        }
    }
</style>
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
<div class="content-section">
    <!-- Filter Buttons - ENLARGED -->
    <div class="text-center mb-5">
        <div class="btn-group" role="group">
            <a href="{{ route('journalism', 'arabic') }}"
                class="btn {{ $type === 'arabic' ? 'custom-btn' : 'btn-outline-secondary' }}">
                الصحافة العربية
            </a>
            <a href="{{ route('journalism', 'local') }}"
                class="btn {{ $type === 'local' ? 'custom-btn' : 'btn-outline-secondary' }}">

                الصحافة المحلية
            </a>
            <a href="{{ route('journalism.all') }}"

                class="btn {{ $type === 'all' ? 'custom-btn' : 'btn-outline-secondary' }}">
                جميع المقالات
            </a>
        </div>
    </div>

    <!-- Articles List - ENLARGED -->
    <div class="row">
        @forelse($journalism as $article)
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <!-- Article Image or Icon - ENLARGED -->
                            @if($article->file_path && in_array(strtolower($article->file_type), ['jpg', 'jpeg', 'png', 'gif']))
                            <img src="{{ asset('storage/' . $article->file_path) }}"
                                class="img-fluid rounded article-image"
                                alt="{{ $article->newspaper }}">
                            @else
                            <div class="text-center">
                                <i class="fas fa-newspaper text-muted"></i>
                            </div>
                            @endif
                        </div>

                        <div class="col-md-8">
                            <!-- Article Type Badge - ENLARGED -->
                            <span class="badge {{ $article->is_local ? 'bg-success' : 'bg-primary' }} mb-3">
                                <i class="fas {{ $article->is_local ? 'fa-map-marker-alt' : 'fa-globe-asia' }} me-2"></i>
                                {{ $article->is_local ? 'صحافة محلية' : 'صحافة عربية' }}
                            </span>

                            <h5 class="card-title">{{ $article->newspaper }}</h5>
                            <p class="card-text">{{ Str::limit($article->description, 200) }}</p>

                            <!-- Publication Date - ENLARGED -->
                            @if($article->published_at)
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt me-2"></i>
                                تاريخ النشر: {{ $article->published_at->format('Y/m/d') }}
                            </small>
                            @endif
                        </div>

                        <div class="col-md-2 text-center">
                            <!-- View Button - ENLARGED -->
                            <button class="btn btn-view-article"
                                onclick="viewArticle({{ $article->id }}, '{{ addslashes($article->newspaper) }}', '{{ addslashes($article->description) }}', '{{ $article->published_at ? $article->published_at->format('Y/m/d') : '' }}', {{ $article->is_local ? 'true' : 'false' }})">
                                <i class="fas fa-eye me-2"></i>
                                عرض المقال
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                لا توجد مقالات صحفية متاحة في هذا القسم
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination - ENLARGED -->
    @if($journalism->hasPages())
    <div class="d-flex justify-content-center mt-5">
        {{ $journalism->links() }}
    </div>
    @endif
</div>

<!-- Article Modal - ENLARGED -->
<div class="modal fade" id="articleModal" tabindex="-1" aria-labelledby="articleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #880202 0%, #B22222 100%); color: white;">
                <h5 class="modal-title" id="articleModalLabel">
                    <i class="fas fa-newspaper me-3"></i>
                    عرض المقال
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <span id="articleTypeBadge" class="badge"></span>
                </div>
                <h4 id="articleTitle" style="color: #8b0000;"></h4>
                <div id="articleContent" style="line-height: 2; text-align: justify;"></div>
                <div id="articleDate" class="text-muted">
                    <i class="fas fa-calendar-alt me-2"></i>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    إغلاق
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function viewArticle(id, title, content, publishedDate, isLocal) {
        // Set modal content
        document.getElementById('articleTitle').textContent = title;
        document.getElementById('articleContent').innerHTML = content.replace(/\n/g, '<br>');

        // Set article type badge
        const badge = document.getElementById('articleTypeBadge');
        if (isLocal) {
            badge.className = 'badge bg-success';
            badge.innerHTML = '<i class="fas fa-map-marker-alt me-2"></i>الصحافة المحلية';
        } else {
            badge.className = 'badge bg-primary';
            badge.innerHTML = '<i class="fas fa-globe-asia me-2"></i>الصحافة العربية';
        }

        // Set publication date
        if (publishedDate) {
            document.getElementById('articleDate').innerHTML = '<i class="fas fa-calendar-alt me-2"></i>تاريخ النشر: ' + publishedDate;
        } else {
            document.getElementById('articleDate').innerHTML = '';
        }

        // Show modal - Fixed typo
        const modal = new bootstrap.Modal(document.getElementById('articleModal'));
        modal.show();
    }
</script>
@endsection