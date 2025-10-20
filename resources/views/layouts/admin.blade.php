<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة التحكم - الموسيقار عبد العزيز ناصر')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
            direction: rtl;
        }

        .sidebar {
            background: linear-gradient(135deg, #8b0000 0%, #dc143c 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            width: 280px;
            z-index: 1000;
            transform: translateX(0);
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar.mobile-hidden {
            transform: translateX(100%);
        }

        .sidebar .nav-link {
            color: #f5e6d3;
            padding: 15px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            position: relative;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
            transform: translateX(-5px);
        }

        .sidebar .nav-link i {
            margin-left: 10px;
            width: 20px;
            text-align: center;
        }

        .sidebar .nav-link .nav-text {
            display: flex;
            align-items: center;
            flex: 1;
        }

        .sidebar .nav-link .badge {
            font-size: 0.7rem;
            padding: 3px 8px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .main-content {
            margin-right: 280px;
            padding: 20px;
            min-height: 100vh;
            transition: margin-right 0.3s ease;
        }

        .navbar-admin {
            background: #fff;
            border-bottom: 3px solid #8b0000;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card-admin {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-top: 3px solid #8b0000;
            margin-bottom: 20px;
        }

        .btn-admin {
            background: #8b0000;
            border-color: #8b0000;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-admin:hover {
            background: #dc143c;
            border-color: #dc143c;
            color: white;
        }

        .table-admin th {
            background: #8b0000;
            color: white;
            border: none;
        }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-brand h4 {
            color: #ffd700;
            margin: 0;
            font-weight: 700;
        }

        .mobile-toggle {
            display: none;
            position: fixed;
            top: 15px;
            right: 15px;
            z-index: 1001;
            background: #8b0000;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            font-size: 18px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                max-width: 300px;
                transform: translateX(100%);
            }

            .sidebar.mobile-visible {
                transform: translateX(0);
            }

            .main-content {
                margin-right: 0;
                padding: 60px 15px 20px;
            }

            .mobile-toggle {
                display: block;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .navbar-admin .container-fluid {
                padding-right: 60px;
            }
        }

        @media (max-width: 576px) {
            .sidebar-brand h4 {
                font-size: 1.2rem;
            }

            .sidebar .nav-link {
                padding: 12px 20px;
                font-size: 14px;
            }

            .main-content {
                padding: 60px 10px 20px;
            }
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
        }

        .card {
            border-radius: 10px;
        }

        /* Notification badge styles */
        .nav-badge {
            position: absolute;
            top: 5px;
            left: 20px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            line-height: 1;
            min-width: 18px;
            text-align: center;
        }
    </style>
</head>

<body>
    @auth('admin')
    <button class="mobile-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4>لوحة التحكم</h4>
            <p class="text-light mb-0">{{ auth('admin')->user()->name }}</p>
        </div>

        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <div class="nav-text">
                    <i class="fas fa-tachometer-alt"></i> الرئيسية
                </div>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.albums.*') ? 'active' : '' }}" href="{{ route('admin.albums.index') }}">
                <div class="nav-text">
                    <i class="fas fa-music"></i> الألبومات
                </div>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.journalism.*') ? 'active' : '' }}" href="{{ route('admin.journalism.index') }}">
                <div class="nav-text">
                    <i class="fas fa-newspaper"></i> الصحافة
                </div>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.attachments.*') ? 'active' : '' }}" href="{{ route('admin.attachments.index') }}">
                <div class="nav-text">
                    <i class="fas fa-paperclip"></i> المرفقات
                </div>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.guests.*') ? 'active' : '' }}" href="{{ route('admin.guests.index') }}">
                <div class="nav-text">
                    <i class="fas fa-comments"></i> رسائل الزوار
                </div>
                @php
                $unreadCount = \App\Models\Guest::where('view', 0)->count();
                @endphp
                @if($unreadCount > 0)
                <span class="badge bg-danger">{{ $unreadCount }}</span>
                @endif
            </a>
        </nav>
    </div>
    @endauth

    <div class="main-content">
        @auth('admin')
        <nav class="navbar navbar-expand-lg navbar-admin">
            <div class="container-fluid">
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i> {{ auth('admin')->user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank">عرض الموقع</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">تسجيل الخروج</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        @endauth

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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');

            sidebar.classList.toggle('mobile-visible');
            overlay.classList.toggle('show');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');

            sidebar.classList.remove('mobile-visible');
            overlay.classList.remove('show');
        }

        // Close sidebar when clicking on nav links on mobile
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // Auto-update unread count every 30 seconds
        setInterval(function() {
            fetch('{{ route("admin.dashboard.unread") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.querySelector('.nav-link .badge');
                    if (data.count > 0) {
                        if (badge) {
                            badge.textContent = data.count;
                            badge.style.display = 'inline-block';
                        } else {
                            // Create badge if it doesn't exist
                            const guestsLink = document.querySelector('a[href*="guests"]');
                            if (guestsLink) {
                                const newBadge = document.createElement('span');
                                newBadge.className = 'badge bg-danger';
                                newBadge.textContent = data.count;
                                guestsLink.appendChild(newBadge);
                            }
                        }
                    } else {
                        if (badge) {
                            badge.style.display = 'none';
                        }
                    }
                })
                .catch(error => console.error('Error fetching unread count:', error));
        }, 30000);
    </script>

    @yield('scripts')
</body>

</html>