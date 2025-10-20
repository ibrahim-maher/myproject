@extends('layouts.frontend')

@section('title', 'سجل الزوار - الموسيقار عبد العزيز ناصر')

@section('additional-styles')
<style>
    .guest-stats {
        background: rgba(255, 255, 255, 0.95);
        border: 3px solid #b8860b;
        border-radius: 15px;
        padding: 20px;
        margin: 20px 0;
    }

    .stat-box {
        text-align: center;
        padding: 15px;
        background: linear-gradient(45deg, #880202, #B22222);
        color: #f5e6d3;
        border-radius: 10px;
        margin: 5px;
        border: 2px solid #b8860b;
    }

    .stat-number {
        font-size: 2em;
        font-weight: bold;
        color: #DAA520;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
    }

    .guest-message {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid #b8860b;
        border-radius: 15px;
        padding: 20px;
        margin: 15px 0;
        position: relative;
        transition: all 0.3s ease;
    }

    .guest-message:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);
    }

    .guest-message::before {
        content: '"';
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 3em;
        color: #b8860b;
        opacity: 0.3;
        font-family: serif;
    }

    .guest-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-right: 50px;
    }

    .guest-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(45deg, #880202, #B22222);
        color: #f5e6d3;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2em;
        margin-left: 15px;
        border: 3px solid #b8860b;
    }

    .guest-info h5 {
        margin: 0;
        color: #880202;
        font-weight: 700;
    }

    .guest-info small {
        color: #666;
    }

    .guest-text {
        color: #333;
        line-height: 1.8;
        margin-bottom: 15px;
        padding-right: 20px;
        font-size: 1.05em;
    }

    .guest-footer {
        border-top: 1px solid #e9ecef;
        padding-top: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9em;
        color: #666;
    }

    .search-section {
        background: rgba(255, 255, 255, 0.95);
        border: 3px solid #b8860b;
        border-radius: 15px;
        padding: 20px;
        margin: 20px 0;
    }

    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .filter-btn {
        padding: 8px 16px;
        background: #880202;
        color: #f5e6d3;
        border: 2px solid #b8860b;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.9em;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: #b8860b;
        color: #880202;
        transform: translateY(-2px);
    }

    .no-messages {
        text-align: center;
        padding: 50px 20px;
        color: #666;
        background: rgba(255, 255, 255, 0.95);
        border: 3px solid #b8860b;
        border-radius: 15px;
        margin: 20px 0;
    }

    .no-messages i {
        font-size: 4em;
        color: #b8860b;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .pagination {
        justify-content: center;
        margin: 30px 0;
    }

    .page-link {
        background: #880202;
        border-color: #b8860b;
        color: #f5e6d3;
        font-weight: 600;
        margin: 0 2px;
        border-radius: 20px !important;
    }

    .page-link:hover {
        background: #b8860b;
        border-color: #880202;
        color: #880202;
    }

    .page-item.active .page-link {
        background: #b8860b;
        border-color: #880202;
        color: #880202;
    }

    @media (max-width: 768px) {
        .guest-header {
            flex-direction: column;
            text-align: center;
            padding-right: 20px;
        }

        .guest-avatar {
            margin: 0 0 10px 0;
        }

        .filter-buttons {
            justify-content: center;
        }

        .stat-box {
            margin: 5px 0;
        }
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(136, 2, 2, 0.8);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        color: #f5e6d3;
        font-size: 1.2em;
    }

    .loading-overlay .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid rgba(245, 230, 211, 0.3);
        border-top: 5px solid #DAA520;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 20px;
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
<!-- إحصائيات سجل الزوار -->
<div class="guest-stats">
    <h3 class="text-center mb-4" style="color: #880202; font-weight: 700;">
        إحصائيات سجل الزوار
    </h3>
    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="stat-box">
                <div class="stat-number">{{ $stats['total_messages'] }}</div>
                <div>إجمالي الرسائل</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-box">
                <div class="stat-number">{{ $stats['total_countries'] }}</div>
                <div>عدد الدول</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-box">
                <div class="stat-number">{{ $stats['recent_count'] }}</div>
                <div>رسائل الأسبوع</div>
            </div>
        </div>

    </div>

    <!-- أزرار التحكم -->
    <div class="text-center mt-4">
        <button id="showMessagesBtn" class="work-button">
            <i class="fas fa-comments me-2"></i>
            رسائل الزوار
        </button>
    </div>
</div>

<!-- نموذج إضافة رسالة جديدة -->
<div id="commentForm" class="content-section">
    <h3 class="text-center mb-4" style="color: #880202; font-weight: 700;">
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

    <form method="POST" action="{{ route('visitors.store') }}" id="guestForm">
        @csrf
        <div class="row">
            <div class="col-md-6 form-group">
                <label for="name" class="form-label">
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

            <div class="col-md-6 form-group">
                <label for="email" class="form-label">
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

        <div class="form-group">
            <label for="country" class="form-label">
                <i class="fas fa-globe me-1"></i>
                الدولة
            </label>
            <select class="form-control @error('country') is-invalid @enderror"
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

        <div class="form-group">
            <label for="message" class="form-label">
                <i class="fas fa-comment-alt me-1"></i>
                رسالتك
            </label>
            <textarea class="form-control @error('message') is-invalid @enderror"
                id="message"
                name="message"
                rows="6"
                placeholder="شاركنا انطباعاتك وذكرياتك مع موسيقى الأستاذ عبد العزيز ناصر..."
                required>{{ old('message') }}</textarea>
            <small class="text-muted">الحد الأدنى: 10 أحرف، الحد الأقصى: 1000 حرف</small>
            @error('message')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-paper-plane me-2"></i>إرسال
                </button>
            </div>
            <div class="col-md-6">
                <button type="reset" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-undo me-2"></i>مسح
                </button>
            </div>
        </div>
    </form>
</div>

<!-- رسائل الزوار -->
<div id="messagesSection" class="content-section" style="display: none;">
    <h3 class="text-center mb-4" style="color: #880202; font-weight: 700;">
        <i class="fas fa-comments me-2"></i>
        رسائل الزوار
    </h3>

    @forelse($guests as $guest)
    <div class="guest-message">
        <div class="guest-header">
            <div class="guest-avatar">
                {{ mb_substr($guest->name, 0, 1) }}
            </div>
            <div class="guest-info">
                <h5>{{ $guest->name }}</h5>
                <small>
                    <i class="fas fa-map-marker-alt me-1"></i>
                    {{ $guest->country }} •
                    @if($guest->datetime)
                    {{ \Carbon\Carbon::parse($guest->datetime)->diffForHumans() }}
                    @else
                    تاريخ غير محدد
                    @endif
                </small>
            </div>
        </div>

        <div class="guest-text">
            {{ $guest->comment }}
        </div>

        <div class="guest-footer">
            <div>
                <i class="fas fa-calendar-alt me-1"></i>
                @if($guest->datetime)
                {{ \Carbon\Carbon::parse($guest->datetime)->format('Y-m-d') }}
                @else
                تاريخ غير محدد
                @endif
            </div>
            <div>
                @if($guest->view == 0)
                <span class="badge bg-warning text-dark">جديد</span>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="no-messages">
        <i class="fas fa-inbox"></i>
        <h4>لا توجد رسائل</h4>
        <p>كن أول من يكتب رسالة في السجل</p>
    </div>
    @endforelse

    <!-- ترقيم الصفحات -->
    @if($guests->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $guests->links() }}
    </div>
    @endif
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="text-center">
        <div class="spinner"></div>
        <div>جاري التحميل...</div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page loaded, initializing scripts...');

        // Get button, messages section, and comment form
        var showMessagesBtn = document.getElementById('showMessagesBtn');
        var messagesSection = document.getElementById('messagesSection');
        var commentForm = document.getElementById('commentForm');

        console.log('Button found:', showMessagesBtn);
        console.log('Messages section found:', messagesSection);
        console.log('Comment form found:', commentForm);

        // Simple toggle function
        if (showMessagesBtn && messagesSection && commentForm) {
            showMessagesBtn.onclick = function() {
                console.log('Button clicked');

                if (messagesSection.style.display === 'none' || messagesSection.style.display === '') {
                    console.log('Showing messages section, hiding comment form');

                    // Show messages section
                    messagesSection.style.display = 'block';
                    this.style.backgroundColor = '#b8860b';
                    this.style.color = '#880202';
                    this.innerHTML = '<i class="fas fa-pen me-2"></i>أضف رسالة جديدة';

                    // Hide comment form
                    commentForm.style.display = 'none';

                    // Scroll to messages
                    setTimeout(function() {
                        messagesSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 200);
                } else {
                    console.log('Hiding messages section, showing comment form');

                    // Hide messages section
                    messagesSection.style.display = 'none';
                    this.style.backgroundColor = '#880202';
                    this.style.color = '#f5e6d3';
                    this.innerHTML = '<i class="fas fa-comments me-2"></i>رسائل الزوار';

                    // Show comment form
                    commentForm.style.display = 'block';

                    // Scroll to comment form
                    setTimeout(function() {
                        commentForm.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 200);
                }
            };
        } else {
            console.log('Button, section, or form not found');
        }

        // Character counter for textarea
        var messageTextarea = document.getElementById('message');
        if (messageTextarea) {
            console.log('Setting up character counter');

            var charCountDiv = document.createElement('div');
            charCountDiv.style.textAlign = 'left';
            charCountDiv.style.marginTop = '5px';
            charCountDiv.style.fontSize = '12px';
            charCountDiv.style.color = '#666';
            messageTextarea.parentNode.appendChild(charCountDiv);

            function updateCharCount() {
                var count = messageTextarea.value.length;
                var max = 1000;

                charCountDiv.textContent = count + '/' + max + ' حرف';

                if (count > max - 100) {
                    charCountDiv.style.color = '#dc3545';
                } else {
                    charCountDiv.style.color = '#666';
                }
            }

            messageTextarea.addEventListener('input', updateCharCount);
            updateCharCount();
        }

        // Form submission
        var form = document.getElementById('guestForm');
        var loadingOverlay = document.getElementById('loadingOverlay');

        if (form) {
            form.addEventListener('submit', function(e) {
                console.log('Form submitted');

                var submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الإرسال...';
                }

                if (loadingOverlay) {
                    loadingOverlay.style.display = 'flex';
                }
            });
        }

        // Auto-hide alerts
        var alerts = document.querySelectorAll('.alert-dismissible');
        for (var i = 0; i < alerts.length; i++) {
            (function(alert) {
                setTimeout(function() {
                    if (alert && alert.parentNode) {
                        alert.style.opacity = '0';
                        setTimeout(function() {
                            if (alert.parentNode) {
                                alert.parentNode.removeChild(alert);
                            }
                        }, 300);
                    }
                }, 5000);
            })(alerts[i]);
        }

        // Simple form validation
        var nameInput = document.getElementById('name');
        var emailInput = document.getElementById('email');
        var messageInput = document.getElementById('message');

        if (nameInput) {
            nameInput.addEventListener('blur', function() {
                if (this.value.length < 2) {
                    this.style.borderColor = '#dc3545';
                } else {
                    this.style.borderColor = '#b8860b';
                }
            });
        }

        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(this.value)) {
                    this.style.borderColor = '#dc3545';
                } else {
                    this.style.borderColor = '#b8860b';
                }
            });
        }

        if (messageInput) {
            messageInput.addEventListener('blur', function() {
                if (this.value.length < 10) {
                    this.style.borderColor = '#dc3545';
                } else {
                    this.style.borderColor = '#b8860b';
                }
            });
        }

        console.log('All scripts initialized successfully');
    });
</script>
@endsection