@extends('layouts.app')

@section('title', 'الرئيسية - الموسيقار عبد العزيز ناصر')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        color: #f5e6d3;
        padding: 60px 0;
        text-align: center;
        border-radius: 15px;
        margin-bottom: 30px;
    }

    .hero-title {
        font-size: 3em;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero-subtitle {
        font-size: 1.5em;
        font-weight: 400;
        opacity: 0.95;
    }

    .works-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .work-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 2px solid #8B0000;
    }

    .work-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(139, 0, 0, 0.3);
    }

    .work-card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .work-card-body {
        padding: 20px;
    }

    .work-card-title {
        font-size: 1.3em;
        font-weight: 600;
        color: #8B0000;
        margin-bottom: 10px;
    }

    .work-card-text {
        color: #666;
        line-height: 1.6;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #DC143C, #8B0000);
        transform: translateY(-2px);
        border: 2px solid #DAA520;
        color: white;
    }

    .section-title {
        text-align: center;
        font-size: 2.5em;
        color: #8B0000;
        margin: 40px 0;
        font-weight: 700;
        position: relative;
        padding-bottom: 15px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, transparent, #DAA520, transparent);
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2em;
        }

        .hero-subtitle {
            font-size: 1.2em;
        }

        .section-title {
            font-size: 1.8em;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <h1 class="hero-title">الموسيقار عبد العزيز ناصر</h1>
    <p class="hero-subtitle">رحلة فنية عبر التراث والأصالة</p>
</div>

<!-- Featured Albums Section -->
@if(isset($featuredAlbums) && count($featuredAlbums) > 0)
<h2 class="section-title">الأعمال المميزة</h2>

<div class="works-grid">
    @foreach($featuredAlbums as $album)
    <div class="work-card">
        @if($album->cover_image)
        <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" class="work-card-img">
        @else
        <div class="work-card-img" style="background: linear-gradient(135deg, #8B0000, #DC143C);"></div>
        @endif

        <div class="work-card-body">
            <h3 class="work-card-title">{{ $album->title }}</h3>
            <p class="work-card-text">
                {{ Str::limit($album->description, 100) }}
            </p>
            <a href="{{ route('album.details', $album->id) }}" class="btn-primary-custom">
                عرض التفاصيل
            </a>
        </div>
    </div>
    @endforeach
</div>

<div class="text-center mt-5">
    <a href="{{ route('art-works') }}" class="btn-primary-custom" style="font-size: 1.2em; padding: 15px 40px;">
        عرض جميع الأعمال
    </a>
</div>
@else
<div class="text-center py-5">
    <h3 class="text-muted">لا توجد أعمال متاحة حالياً</h3>
</div>
@endif
@endsection

@section('scripts')
<script>
    // Add any page-specific JavaScript here
</script>
@endsection