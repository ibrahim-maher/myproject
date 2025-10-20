@extends('layouts.frontend')

@section('title', $journalism->newspaper . ' - الموسيقار عبد العزيز ناصر')

@section('content')
<div class="content-section">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <!-- Back Button -->
                    <div class="mb-3">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-right"></i> العودة
                        </a>
                    </div>

                    <!-- Article Type Badge -->
                    <span class="badge {{ $journalism->is_local ? 'bg-success' : 'bg-primary' }} mb-3">
                        {{ $journalism->is_local ? 'الصحافة المحلية' : 'الصحافة العربية' }}
                    </span>

                    <!-- Article Title -->
                    <h1 class="mb-3" style="color: #8b0000;">{{ $journalism->newspaper }}</h1>

                    <!-- Publication Date -->
                    @if($journalism->published_at)
                    <p class="text-muted mb-4">
                        <i class="fas fa-calendar-alt"></i>
                        نشر بتاريخ: {{ $journalism->published_at->format('Y/m/d') }}
                    </p>
                    @endif

                    <!-- Article Content -->
                    <div class="article-content">
                        {!! nl2br(e($journalism->description)) !!}
                    </div>

                    <!-- Download Button -->
                    @if($journalism->file_path)
                    <div class="text-center mt-4">
                        <a href="{{ route('journalism.download', $journalism->id) }}"
                            class="btn btn-primary">
                            <i class="fas fa-download"></i> تحميل المقال
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection