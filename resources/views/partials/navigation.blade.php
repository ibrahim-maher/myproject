<nav class="fixed-nav" id="fixedNav">
    <div class="container">
        <div class="navbar-container">
            <!-- Logo -->
            <a href="{{ route('main') }}" class="nav-logo">
            </a>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="فتح القائمة">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Navigation Menu Container -->
            <div class="nav-pills-container" id="navPillsContainer">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('biography') ? 'active' : '' }}" href="{{ route('biography') }}">
                            السيرة الذاتية
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('award') ? 'active' : '' }}" href="{{ route('award') }}">
                            جائزة الدولة التقديرية
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('journalism.local') ? 'active' : '' }}" href="{{ route('journalism.local') }}">
                            الصحافة المحلية
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('journalism.arabic') ? 'active' : '' }}" href="{{ route('journalism.arabic') }}">
                            الصحافة العربية
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('videos') ? 'active' : '' }}" href="{{ route('videos') }}">
                            الفيديو
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('images') ? 'active' : '' }}" href="{{ route('images') }}">
                            البوم الصور
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guestbook') ? 'active' : '' }}" href="{{ route('guestbook') }}">
                            سجل الزوار
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="https://dashboard.abdulaziznaser.com/" target="_blank">
                            Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>