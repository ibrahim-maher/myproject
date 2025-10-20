<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'الموسيقار عبد العزيز ناصر')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f5e6d3;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* Side Images */
        .side-img {
            position: fixed;
            top: 0;
            height: 100vh;
            width: 200px;
            object-fit: cover;
            z-index: 1;
        }

        .left-img {
            left: 0;
        }

        .right-img {
            right: 0;
        }

        /* Main Content Container */
        .content-container {
            flex: 1;
            margin: 0 200px;
            background-color: rgba(255, 255, 255, 0.9);
            min-height: 100vh;
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header-container {
            width: 100%;
            background-color: #8B0000;
            padding: 0;
        }

        .header-img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Navigation */
        .navigation-container {
            background-color: #f5e6d3;
            padding: 20px 0;
            border-bottom: 3px solid #8B0000;
        }

        .nav-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            padding: 0 20px;
        }

        .nav-btn {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #f5e6d3;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            border: 2px solid transparent;
        }

        .nav-btn:hover {
            background: linear-gradient(135deg, #DC143C, #8B0000);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
            color: #fff;
            border: 2px solid #f5e6d3;
        }

        .nav-btn.active {
            background: linear-gradient(135deg, #660000, #8B0000);
            color: #fff;
            border: 2px solid #DAA520;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            padding: 30px;
            background-color: #fff;
        }

        /* Footer */
        .footer-component {
            background-color: #8B0000;
            color: #f5e6d3;
            padding: 20px;
            text-align: center;
            border-top: 3px solid #DAA520;
        }

        .footer-text {
            font-size: 20px;
            margin: 0;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .side-img {
                width: 150px;
            }

            .content-container {
                margin: 0 150px;
            }
        }

        @media (max-width: 992px) {
            .side-img {
                width: 100px;
            }

            .content-container {
                margin: 0 100px;
            }

            .nav-btn {
                font-size: 16px;
                padding: 10px 25px;
            }
        }

        @media (max-width: 768px) {
            .side-img {
                display: none;
            }

            .content-container {
                margin: 0;
                width: 100%;
            }

            .nav-buttons {
                flex-direction: column;
                align-items: center;
            }

            .nav-btn {
                width: 80%;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .header-container {
                padding: 0;
            }

            .main-content {
                padding: 15px;
            }

            .footer-text {
                font-size: 16px;
            }

            .nav-btn {
                font-size: 14px;
                padding: 8px 20px;
                width: 90%;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
    <div class="page-wrapper">
        <!-- Left Side Image -->
        <img class="side-img left-img" src="{{ asset('assets/Photos/left.jpg') }}" alt="Side decoration">

        <!-- Main Content Container -->
        <div class="content-container">
            <!-- Header -->
            <div class="header-container">
                @if(isset($showHeader) && $showHeader)
                <img src="{{ asset('assets/Photos/home/header.jpg') }}" alt="Header" class="header-img">
                @endif
            </div>

            <!-- Navigation -->
            <nav class="navigation-container">
                <div class="nav-buttons">
                    <a href="{{ route('home') }}" class="nav-btn {{ request()->routeIs('home') ? 'active' : '' }}">
                        الرئيسية
                    </a>
                    <a href="{{ route('art-works') }}" class="nav-btn {{ request()->routeIs('art-works*') ? 'active' : '' }}">
                        الأعمال الفنية
                    </a>
                    <a href="{{ route('biographical') }}" class="nav-btn {{ request()->routeIs('biographical') ? 'active' : '' }}">
                        السيرة الذاتية
                    </a>
                    <a href="{{ route('journalism', 'arabic') }}" class="nav-btn {{ request()->routeIs('journalism') && request('type') == 'arabic' ? 'active' : '' }}">
                        الصحافة العربية
                    </a>
                    <a href="{{ route('journalism', 'local') }}" class="nav-btn {{ request()->routeIs('journalism') && request('type') == 'local' ? 'active' : '' }}">
                        الصحافة المحلية
                    </a>
                    <a href="{{ route('attachments.images') }}" class="nav-btn {{ request()->routeIs('attachments.images') ? 'active' : '' }}">
                        الصور
                    </a>
                    <a href="{{ route('attachments.videos') }}" class="nav-btn {{ request()->routeIs('attachments.videos') ? 'active' : '' }}">
                        الفيديو
                    </a>
                    <a href="{{ route('visitors.form') }}" class="nav-btn {{ request()->routeIs('visitors.form') ? 'active' : '' }}">
                        سجل الزوار
                    </a>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="main-content">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="footer-component">
                <p class="footer-text">هذا الموقع إهداء للفنان وليس الموقع الرسمي</p>
                <small>&copy; {{ date('Y') }} - جميع الحقوق محفوظة</small>
            </footer>
        </div>

        <!-- Right Side Image -->
        <img class="side-img right-img" src="{{ asset('assets/Photos/right.jpg') }}" alt="Side decoration">
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>

</html>