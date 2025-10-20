@extends('layouts.frontend')

@section('title', 'سجل الزوار - الموسيقار عبد العزيز ناصر')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.9), rgba(205, 92, 92, 0.8)),
        url('{{ asset(' images/music-bg.jpg') }}') center/cover;
        padding: 4rem 0;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 49%, rgba(255, 215, 0, 0.1) 50%, transparent 51%);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(100%);
        }
    }

    .artist-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid #ffd700;
        box-shadow: 0 0 30px rgba(255, 215, 0, 0.3);
        position: relative;
    }

    .artist-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .artist-circle:hover img {
        transform: scale(1.1);
    }

    .work-button {
        background: linear-gradient(45deg, #8b0000, #cd5c5c);
        color: white;
        padding: 12px 25px;
        margin: 0.5rem;
        border-radius: 25px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        display: inline-block;
    }

    .work-button:hover {
        background: linear-gradient(45deg, #cd5c5c, #8b0000);
        color: #ffd700;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.3);
        border-color: #ffd700;
    }

    .stats-section {
        background: rgba(255, 255, 255, 0.95);
        padding: 2rem;
        border-radius: 20px;
        margin: 2rem 0;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .stat-card {
        text-align: center;
        padding: 1.5rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 15px;
        margin-bottom: 1rem;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        transform: rotate(45deg);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .visitor-form {
        background: rgba(255, 255, 255, 0.98);
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        margin-bottom: 3rem;
        border-top: 5px solid #8b0000;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: #8b0000;
        box-shadow: 0 0 15px rgba(139, 0, 0, 0.1);
    }

    .btn-submit {
        background: linear-gradient(45deg, #8b0000, #cd5c5c);
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-submit:hover {
        background: linear-gradient(45deg, #cd5c5c, #8b0000);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 0, 0, 0.3);
    }

    .btn-submit::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.3s ease, height 0.3s ease;
    }

    .btn-submit:hover::before {
        width: 300px;
        height: 300px;
    }

    .messages-section {
        margin-top: 3rem;
    }

    .message-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #8b0000;
        transition: all 0.3s ease;
        position: relative;
    }

    .message-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .message-card::before {
        content: '"';
        position: absolute;
        top: 10px;
        left: 20px;
        font-size: 4rem;
        color: #8b0000;
        opacity: 0.3;
        font-family: serif;
    }

    .message-header {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding-right: 3rem;
    }

    .visitor-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(45deg, #8b0000, #cd5c5c);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
        margin-left: 1rem;
    }

    .visitor-info h5 {
        margin: 0;
        color: #333;
        font-weight: 600;
    }

    .visitor-info small {
        color: #666;
        display: block;
    }

    .country-flag {
        display: inline-block;
        width: 20px;
        height: 15px;
        background: #8b0000;
        border-radius: 2px;
        margin-right: 5px;
    }

    .message-text {
        color: #555;
        line-height: 1.8;
        font-size: 1.05rem;
        margin-bottom: 1rem;
        padding-right: 1rem;
    }

    .message-footer {
        border-top: 1px solid #eee;
        padding-top: 1rem;
        display: flex;
        justify-content: between;
        align-items: center;
        font-size: 0.9rem;
        color: #888;
    }

    .search-section {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }

    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .filter-btn {
        padding: 8px 16px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 20px;
        text-decoration: none;
        color: #666;
        transition: all 0.3s ease;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: #8b0000;
        color: white;
        border-color: #8b0000;
    }

    .no-messages {
        text-align: center;
        padding: 3rem;
        color: #666;
    }

    .no-messages i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 2rem 0;
        }

        .artist-circle {
            width: 120px;
            height: 120px;
        }

        .work-button {
            display: block;
            margin: 0.5rem 0;
        }

        .visitor-form {
            padding: 1.5rem;
        }

        .message-header {
            flex-direction: column;
            align-items: flex-start;
            padding-right: 1rem;
        }

        .visitor-avatar {
            margin: 0.5rem 0;
        }
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        display: none;
    }

    .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #8b0000;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>
@endsection

@section('header-content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center">
            <div class="col-md-8">
                <div class="artist-circle mx-auto mb-4">
                    <img src="{{ asset('images/artist-photo.jpg') }}" alt="عبد العزيز ناصر">
                </div>

                <h1 class="mb-3" style="font-size: 2.5rem; font-weight: bold;">الموسيقار عبد العزيز ناصر</h1>
                <p class="mb-4" style="font-size: 1.2rem; opacity: 0.9;">أسطورة الموسيقى العربية</p>

                <div class="d-flex justify-content-center flex-wrap">
                    <a href="{{ route('art-works') }}" class="work-button">الأعمال الوطنية</a>
                    <a href="{{ route('art-works') }}" class="work-button">الأعمال الفولكلورية</a>
                    <a href="{{ route('art-works') }}" class="work-button">الأعمال العاطفية</a>
                    <a href="{{ route('art-works') }}" class="work-button">أغاني أطفال</a>
                </div>

                <h2 class="mt-4" style="color: #ffd700; font-size: 2rem;">سجل الزوار</h2>
                <p style="opacity: 0.8;">شاركنا كلماتك وانطباعاتك عن الموسيقار الكبير</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <!-- Statistics Section -->
    <div class="stats-section">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_messages'] }}</div>
                    <div>إجمالي الرسائل</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                    <div class="stat-number">{{ $stats['total_countries'] }}</div>
                    <div>عدد الدول</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    <div class="stat-number">{{ $stats['recent_count'] }}</div>
                    <div>رسائل هذا الأسبوع</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                    <div class="stat-number">{{ count($stats['top_countries']) }}</div>
                    <div>دول نشطة</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add New Message Form -->
    <div class="visitor-form">
        <h3 class="text-center mb-4" style="color: #8b0000;">
            <i class="fas fa-pen-fancy me-2"></i>
            أضف رسالتك الجديدة
        </h3>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>يرجى تصحيح الأخطاء التالية:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form method="POST" action="{{ route('visitors.store') }}" id="visitorForm">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label" style="color: #8b0000; font-weight: 600;">
                        <i class="fas fa-user me-1"></i>
                        الاسم الكامل
                    </label>
                    <input type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="اكتب اسمك الكامل"
                        required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label" style="color: #8b0000; font-weight: 600;">
                        <i class="fas fa-envelope me-1"></i>
                        البريد الإلكتروني
                    </label>
                    <input type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="example@email.com"
                        required>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="country" class="form-label" style="color: #8b0000; font-weight: 600;">
                    <i class="fas fa-globe me-1"></i>
                    الدولة
                </label>
                <select class="form-select @error('country') is-invalid @enderror"
                    id="country"
                    name="country"
                    required>
                    <option value="">اختر دولتك</option>
                    @foreach($countries as $country)
                    <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>
                        {{ $country }}
                    </option>
                    @endforeach
                </select>
                @error('country')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="message" class="form-label" style="color: #8b0000; font-weight: 600;">
                    <i class="fas fa-comment-alt me-1"></i>
                    رسالتك
                </label>
                <textarea class="form-control @error('message') is-invalid @enderror"
                    id="message"
                    name="message"
                    rows="6"
                    placeholder="شاركنا انطباعاتك وذكرياتك مع موسيقى الأستاذ عبد العزيز ناصر..."
                    required>{{ old('message') }}</textarea>
                <div class="form-text">الحد الأدنى: 10 أحرف، الحد الأقصى: 1000 حرف</div>
                @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mx-auto text-center">
                    <button type="submit" class="btn btn-submit w-100">
                        <i class="fas fa-paper-plane me-2"></i>
                        إرسال الرسالة
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-section">
        <h4 class="mb-3" style="color: #8b0000;">
            <i class="fas fa-search me-2"></i>
            البحث والتصفح
        </h4>

        <form method="GET" class="row align-items-end">
            <div class="col-md-6 mb-3">
                <input type="text"
                    class="form-control"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="ابحث في الرسائل والأسماء...">
            </div>
            <div class="col-md-4 mb-3">
                <select class="form-select" name="country">
                    <option value="">جميع الدول</option>
                    @foreach($messageCountries as $country)
                    <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>
                        {{ $country }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-3">
                <button type="submit" class="btn btn-primary w-100">بحث</button>
            </div>
        </form>

        <div class="filter-buttons">
            <a href="{{ route('visitors.index') }}" class="filter-btn {{ !request()->hasAny(['search', 'country']) ? 'active' : '' }}">
                جميع الرسائل
            </a>
            @foreach($stats['top_countries'] as $country => $count)
            <a href="{{ route('visitors.index', ['country' => $country]) }}"
                class="filter-btn {{ request('country') == $country ? 'active' : '' }}">
                {{ $country }} ({{ $count }})
            </a>
            @endforeach
        </div>
    </div>

    <!-- Messages Section -->
    <div class="messages-section">
        <h3 class="mb-4" style="color: #8b0000;">
            <i class="fas fa-comments me-2"></i>
            رسائل الزوار
            @if(request()->hasAny(['search', 'country']))
            <small class="text-muted">({{ $visitors->total() }} نتيجة)</small>
            @endif
        </h3>

        @forelse($visitors as $visitor)
        <div class="message-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="message-header">
                <div class="visitor-avatar">
                    {{ mb_substr($visitor->name, 0, 1) }}
                </div>
                <div class="visitor-info">
                    <h5>{{ $visitor->name }}</h5>
                    <small>
                        <span class="country-flag"></span>
                        {{ $visitor->country }} •
                        {{ $visitor->created_at->diffForHumans() }}
                    </small>
                </div>
            </div>

            <div class="message-text">
                {{ $visitor->message }}
            </div>

            <div class="message-footer">
                <div>
                    <i class="fas fa-calendar-alt me-1"></i>
                    {{ $visitor->created_at->format('Y-m-d') }}
                </div>
                <div>
                    <a href="{{ route('visitors.show', $visitor->id) }}" class="text-decoration-none">
                        عرض التفاصيل <i class="fas fa-arrow-left me-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="no-messages">
            <i class="fas fa-inbox"></i>
            <h4>لا توجد رسائل</h4>
            <p>
                @if(request()->hasAny(['search', 'country']))
                لم يتم العثور على رسائل تطابق البحث الحالي
                <br>
                <a href="{{ route('visitors.index') }}" class="btn btn-outline-primary mt-2">
                    عرض جميع الرسائل
                </a>
                @else
                كن أول من يكتب رسالة في السجل
                @endif
            </p>
        </div>
        @endforelse

        <!-- Pagination -->
        @if($visitors->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $visitors->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Form submission handler
        const form = document.getElementById('visitorForm');
        const loadingOverlay = document.getElementById('loadingOverlay');

        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الإرسال...';
            loadingOverlay.style.display = 'flex';
        });

        // Character counter for message textarea
        const messageTextarea = document.getElementById('message');
        const charCountDiv = document.createElement('div');
        charCountDiv.className = 'form-text text-end';
        messageTextarea.parentNode.appendChild(charCountDiv);

        function updateCharCount() {
            const count = messageTextarea.value.length;
            const max = 1000;
            const remaining = max - count;

            charCountDiv.innerHTML = `${count}/${max} حرف`;
            charCountDiv.style.color = remaining < 100 ? '#dc3545' : '#6c757d';

            if (count > max) {
                messageTextarea.classList.add('is-invalid');
            } else {
                messageTextarea.classList.remove('is-invalid');
            }
        }

        messageTextarea.addEventListener('input', updateCharCount);
        updateCharCount();

        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                if (alert && alert.parentNode) {
                    alert.classList.add('fade');
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }
            }, 5000);
        });

        // Live search functionality
        let searchTimeout;
        const searchInput = document.querySelector('input[name="search"]');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if (this.value.length >= 2) {
                        performLiveSearch(this.value);
                    }
                }, 500);
            });
        }

        function performLiveSearch(query) {
            // You can implement live search suggestions here
            console.log('Searching for:', query);
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add loading state to filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!this.classList.contains('active')) {
                    loadingOverlay.style.display = 'flex';
                }
            });
        });

        // Form validation enhancement
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });

        function validateField(field) {
            const value = field.value.trim();

            switch (field.name) {
                case 'name':
                    if (value.length < 2) {
                        setFieldError(field, 'الاسم يجب أن يكون حرفين على الأقل');
                    } else if (!/^[\p{Arabic}\p{L}\s\-\.]+$/u.test(value)) {
                        setFieldError(field, 'الاسم يجب أن يحتوي على حروف فقط');
                    } else {
                        clearFieldError(field);
                    }
                    break;

                case 'email':
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(value)) {
                        setFieldError(field, 'البريد الإلكتروني غير صحيح');
                    } else {
                        clearFieldError(field);
                    }
                    break;

                case 'message':
                    if (value.length < 10) {
                        setFieldError(field, 'الرسالة يجب أن تكون 10 أحرف على الأقل');
                    } else if (value.length > 1000) {
                        setFieldError(field, 'الرسالة لا يجب أن تزيد عن 1000 حرف');
                    } else {
                        clearFieldError(field);
                    }
                    break;
            }
        }

        function setFieldError(field, message) {
            field.classList.add('is-invalid');
            let feedback = field.parentNode.querySelector('.invalid-feedback');
            if (!feedback) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                field.parentNode.appendChild(feedback);
            }
            feedback.textContent = message;
        }

        function clearFieldError(field) {
            field.classList.remove('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.remove();
            }
        }
    });

    // Page visibility API to refresh data when user returns
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            // Refresh stats or messages if needed
            setTimeout(() => {
                // location.reload();
            }, 1000);
        }
    });
</script>
@endsection