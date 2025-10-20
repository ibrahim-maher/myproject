<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'الموسيقار عبد العزيز ناصر')</title>

    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS for grid system -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Main wrapper - matches Vue's brief-components */
        .brief-components {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* Side images - exactly as in Vue */
        .img-fluid {
            position: fixed;
            top: 0;
            height: 100vh;
            width: auto;
            max-width: 200px;
            object-fit: cover;
            z-index: 1;
        }

        .left-img {
            left: 0;
        }

        .right-img {
            right: 0;
        }

        /* Content container - matches v-container */
        .content-container {
            flex: 1;
            margin: 0 auto;
            padding: 0 200px;
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 100%;
            background: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Vue row equivalent */
        .relative {
            position: relative;
            width: 100%;
        }

        /* Header container styling */
        .header-continer {
            width: 100%;
            padding: 0;
            margin: 0;
        }

        .pa-0 {
            padding: 0 !important;
        }

        .ma-0 {
            margin: 0 !important;
        }

        /* Header image */
        .header {
            width: 100%;
        }

        .header-img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Home container */
        .home-container {
            padding: 20px;
            width: 100%;
        }

        .mt-8 {
            margin-top: 32px !important;
        }

        /* Subnav styles */
        .subnav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            padding: 20px;
            background: #f8f8f8;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .nav-btn {
            background: #8B0000;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .nav-btn:hover {
            background: #DC143C;
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }

        .nav-btn.active {
            background: #660000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Content styles for journalism page */
        .des {
            padding: 40px;
            text-align: end;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .des h3 {
            color: #333;
            font-size: 1.8em;
            margin-bottom: 10px;
        }

        .des h4 {
            color: #666;
            font-size: 1.2em;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .des h5 {
            color: #999;
            font-size: 1em;
            margin-bottom: 10px;
        }

        .des a {
            color: #8B0000;
            text-decoration: none;
            font-weight: 600;
        }

        .des a:hover {
            text-decoration: underline;
        }

        /* Loading spinner */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #8B0000;
            border-radius: 50%;
            width: 50px;
            height: 50px;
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

        /* Footer Component */
        .footerComponent {
            margin-top: auto;
            background-color: #eedfb6;
            padding: 20px;
            text-align: center;
        }

        .footer {
            background-color: #eedfb6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Cairo", sans-serif;
        }

        .footerText {
            font-size: 28px;
            color: #000;
        }

        /* Pagination styles */
        .pagination {
            display: flex;
            justify-content: center;
            margin: 30px 0;
            gap: 5px;
        }

        .page-link {
            padding: 8px 15px;
            background: white;
            border: 1px solid #ddd;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: #8B0000;
            color: white;
            border-color: #8B0000;
        }

        .page-link.active {
            background: #8B0000;
            color: white;
            border-color: #8B0000;
        }

        /* Text utility class */
        .text {
            font-size: 20px;
            font-weight: 600;
        }

        /* Bootstrap-like utilities */
        .d-flex {
            display: flex !important;
        }

        .align-center {
            align-items: center !important;
        }

        .justify-center {
            justify-content: center !important;
        }

        .text-center {
            text-align: center !important;
        }

        .page-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow: hidden;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .content-container {
                padding: 0 150px;
            }

            .img-fluid {
                max-width: 150px;
            }
        }

        @media (max-width: 992px) {
            .content-container {
                padding: 0 100px;
            }

            .img-fluid {
                max-width: 100px;
            }
        }

        @media (max-width: 768px) {
            .img-fluid {
                display: none;
            }

            .content-container {
                padding: 0 15px;
            }

            .subnav {
                flex-direction: column;
            }

            .nav-btn {
                width: 100%;
                text-align: center;
            }

            .des {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .footerText {
                font-size: 14px;
            }

            .nav-btn {
                font-size: 14px;
                padding: 10px 20px;
            }

            .des h3 {
                font-size: 1.4em;
            }

            .des h4 {
                font-size: 1em;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
    <div class="brief-components">
        <!-- Left Side Image -->
        <img class="img-fluid left-img"
            src="{{ asset('assets/Photos/left.jpg') }}"
            alt="side" />

        <!-- Content Container - v-container equivalent -->
        <div class="container content-container">
            <div class="row relative">
                <div class="col header-continer pa-0 ma-0">
                    <!-- Header -->
                    <div class="header">
                        <img src="{{ asset('assets/Photos/home/header.jpg') }}"
                            alt="logo"
                            class="header-img" />
                    </div>

                    <!-- Home Container with Subnav -->
                    <div class="home-container mt-8">
                        <!-- Subnav Component -->
                        <nav class="subnav">
                            <a href="{{ route('home') }}"
                                class="nav-btn {{ request()->routeIs('home') || request()->routeIs('main') ? 'active' : '' }}">
                                الرئيسية
                            </a>
                            <a href="{{ route('biographical') }}"
                                class="nav-btn {{ request()->routeIs('biographical') ? 'active' : '' }}">
                                السيرة الذاتية
                            </a>
                            <a href="{{ route('journalism', 'local') }}"
                                class="nav-btn {{ request()->routeIs('journalism') && request('type') == 'local' ? 'active' : '' }}">
                                الصحافة المحلية
                            </a>
                            <a href="{{ route('journalism', 'arabic') }}"
                                class="nav-btn {{ request()->routeIs('journalism') && request('type') == 'arabic' ? 'active' : '' }}">
                                الصحافة العربية
                            </a>
                            <a href="{{ route('attachments.images') }}"
                                class="nav-btn {{ request()->routeIs('attachments.images') ? 'active' : '' }}">
                                البوم الصور
                            </a>
                            <a href="{{ route('attachments.videos') }}"
                                class="nav-btn {{ request()->routeIs('attachments.videos') ? 'active' : '' }}">
                                الفيديو
                            </a>
                            <a href="{{ route('visitors.form') }}"
                                class="nav-btn {{ request()->routeIs('visitors.form') ? 'active' : '' }}">
                                سجل الزوار
                            </a>
                        </nav>

                        <!-- Page Content -->
                        @yield('content')
                    </div>
                </div>
            </div>

            <!-- Footer Component (optional - uncomment to show) -->
            <!--
            <div class="footerComponent">
                <footer class="footer">
                    <div class="footerText">هذا الموقع إهداء للفنان وليس الموقع الرسمي</div>
                </footer>
            </div>
            -->
        </div>

        <!-- Right Side Image -->
        <img class="img-fluid right-img"
            src="{{ asset('assets/Photos/right.jpg') }}"
            alt="side" />
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>

</html>