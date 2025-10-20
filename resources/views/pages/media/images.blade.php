@extends('layouts.main')

@section('title', 'البوم الصور - الموسيقار عبد العزيز ناصر')

@section('additional-styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
<style>
    .gallery-item {
        margin-bottom: 30px;
        transition: all 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .gallery-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
    }

    .gallery-item .caption {
        padding: 15px;
        text-align: center;
        background: #fff;
        border-radius: 0 0 10px 10px;
    }

    .gallery-filters {
        margin-bottom: 30px;
        text-align: center;
    }

    .gallery-filters button {
        background: #8B0000;
        color: #F5E6D3;
        border: none;
        padding: 8px 15px;
        margin: 5px;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .gallery-filters button:hover,
    .gallery-filters button.active {
        background: #DAA520;
        color: #8B0000;
        transform: translateY(-2px);
    }
</style>
@endsection

@section('header-content')
<div class="row align-items-center">
    <div class="col-md-4 text-center mb-4 mb-md-0">
        <div class="artist-circle">
            <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
        </div>
    </div>
    <div class="col-md-8">
        <div class="hero-content">
            <h1>البوم الصور</h1>
            <p class="lead">
                مجموعة من الصور النادرة للموسيقار عبد العزيز ناصر خلال مسيرته الفنية.
            </p>
        </div>
    </div>
</div>
@endsection

@section('content')
@include('partials.subnav', [
'title' => 'البوم الصور',
])

<div class="content-section">
    <div class="gallery-filters">
        <button class="filter-btn active" data-filter="all">الكل</button>
        <button class="filter-btn" data-filter="personal">صور شخصية</button>
        <button class="filter-btn" data-filter="concerts">حفلات</button>
        <button class="filter-btn" data-filter="awards">جوائز وتكريمات</button>
    </div>

    @if(isset($images) && count($images) > 0)
    <div class="row gallery-container">
        @foreach($images as $image)
        <div class="col-md-4 col-sm-6 gallery-item" data-category="{{ $image->category }}">
            <a href="{{ asset($image->url) }}" data-lightbox="gallery" data-title="{{ $image->title }}">
                <img src="{{ asset($image->url) }}" alt="{{ $image->title }}" class="img-fluid">
                <div class="caption">
                    <h5>{{ $image->title }}</h5>
                    @if($image->date)
                    <p class="text-muted">{{ $image->date }}</p>
                    @endif
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $images->links() }}
    </div>
    @else
    <div class="text-center">
        <p>لا توجد صور متاحة حاليًا.</p>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // تهيئة Lightbox
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true,
            'albumLabel': "صورة %1 من %2"
        });

        // تصفية الصور
        const filterBtns = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // إزالة الفلتر النشط
                filterBtns.forEach(btn => btn.classList.remove('active'));
                // إضافة الفلتر النشط للزر الحالي
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                galleryItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection