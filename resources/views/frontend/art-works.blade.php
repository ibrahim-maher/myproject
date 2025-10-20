@extends('layouts.frontend')

@section('title', 'الأعمال الفنية - الموسيقار عبد العزيز ناصر')

@section('header-content')
<div class="customCssMainWrapper">
    <!-- Background floating elements -->

    <!-- Central circular hero element -->
    <div class="customCssHeroCircle">
        <!-- Replace this placeholder with your actual image -->
        <div class="customCssCircleContent"></div>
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

    <div class="row">
        @forelse($albums as $album)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                @if($album->image)
                <img src="{{ asset('storage/' . $album->image) }}" class="card-img-top" style="height: 250px; object-fit: cover;" alt="{{ $album->name }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title" style="color: #8b0000;">{{ $album->name }}</h5>
                    <p class="card-text">{{ Str::limit($album->description, 150) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge" style="background: #8b0000;">{{ $album->collection_type_arabic }}</span>
                        <small class="text-muted">{{ $album->total_songs }} أغنية</small>
                    </div>
                    @if($album->release_year)
                    <small class="text-muted d-block mt-2">صدر عام: {{ $album->release_year }}</small>
                    @endif
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('album.show', $album) }}" class="work-button w-100 text-center">استمع للأغاني</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p>لا توجد أعمال فنية متاحة حالياً</p>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $albums->links() }}
    </div>
</div>
@endsection