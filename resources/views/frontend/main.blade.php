<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'عبدالعزيز ناصر')</title>

    <!-- Vuetify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@6.x/css/materialdesignicons.min.css" rel="stylesheet">

    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Navigation Styles */
        .drawer-icon {
            color: #880202;
        }

        .navTltle {
            font-family: 'Cairo', sans-serif;
            color: #880202;
            text-transform: none !important;
        }

        .navBtn {
            background-color: #880202;
            color: #fff !important;
            border-radius: 30px !important;
            margin: 0 5px;
            font-family: 'Cairo', sans-serif;
        }

        .navBtn:hover {
            background-color: #f9f114 !important;
            color: #880202 !important;
        }

        .active {
            background-color: #f9f114 !important;
            color: #880202 !important;
        }

        .navLogo {
            height: 48px;
            width: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .text-color-white {
            color: #fff !important;
            text-transform: none !important;
            text-decoration: none;
        }

        .link {
            text-decoration: none;
        }

        /* Drawer Styles */
        .drawerBtn {
            background-color: #880202;
            color: #fff !important;
            border-radius: 30px !important;
            margin: 7px;
            min-width: 200px !important;
        }

        .drawerBtn:hover {
            background-color: #f9f114 !important;
            color: #880202 !important;
        }

        .admin {
            text-align: center;
        }

        /* Footer Styles */
        .footer {
            background-color: #eedfb6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .footerText {
            font-size: 28px;
            color: #000;
            font-family: 'Cairo', sans-serif;
        }

        @media (max-width: 600px) {
            .footerText {
                font-size: 14px;
            }
        }

        /* Page Layout */
        .page-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-wrapper {
            flex: 1;
        }

        @yield('styles')
    </style>
</head>

<body>
    <div id="app">
        <v-app>
            <!-- App Bar / Navigation -->
            <v-app-bar fixed app color="white">
                <v-container>
                    <v-row align="center">
                        <!-- Menu Icon for Mobile -->
                        <v-btn icon @click="drawer = !drawer" class="d-lg-none d-md-flex">
                            <div class="drawer-icon">
                                <v-icon>mdi-menu</v-icon>
                            </div>
                        </v-btn>

                        <v-spacer class="d-none d-md-flex"></v-spacer>

                        <!-- Navigation Links -->
                        <v-row class="d-flex justify-center">
                            <v-col class="d-none d-md-flex">
                                <v-btn class="navTltle navBtn">
                                    <a class="text-color-white" href="https://dashboard.abdulaziznaser.com/" target="_blank">
                                        Admin
                                    </a>
                                </v-btn>

                                <v-col cols="12" sm="auto" class="ma-0 pa-0 justify-center align-center">
                                    <a href="{{ route('guestbook') }}" class="link">
                                        <v-btn text class="navTltle navBtn {{ request()->routeIs('guestbook') ? 'active' : '' }}">
                                            سجل الزوار
                                        </v-btn>
                                    </a>
                                </v-col>

                                <v-col cols="12" sm="auto" class="ma-0 pa-0 justify-center align-center">
                                    <a href="{{ route('images') }}" class="link">
                                        <v-btn text class="navTltle navBtn {{ request()->routeIs('images') ? 'active' : '' }}">
                                            البوم الصور
                                        </v-btn>
                                    </a>
                                </v-col>

                                <v-col cols="12" sm="auto" class="ma-0 pa-0 justify-center align-center">
                                    <a href="{{ route('videos') }}" class="link">
                                        <v-btn text class="navTltle navBtn {{ request()->routeIs('videos') ? 'active' : '' }}">
                                            الفيديو
                                        </v-btn>
                                    </a>
                                </v-col>

                                <v-col cols="12" sm="auto" class="ma-0 pa-0 justify-center align-center">
                                    <a href="{{ route('ar-journalism') }}" class="link">
                                        <v-btn text class="navTltle navBtn {{ request()->routeIs('ar-journalism') ? 'active' : '' }}">
                                            الصحافه العربية
                                        </v-btn>
                                    </a>
                                </v-col>

                                <v-col cols="12" sm="auto" class="ma-0 pa-0 justify-center align-center">
                                    <a href="{{ route('journalism') }}" class="link">
                                        <v-btn text class="navTltle navBtn {{ request()->routeIs('journalism') ? 'active' : '' }}">
                                            الصحافه المحلية
                                        </v-btn>
                                    </a>
                                </v-col>

                                <v-col cols="12" sm="auto" class="ma-0 pa-0 justify-center align-center">
                                    <a href="{{ route('award') }}" class="link">
                                        <v-btn text class="navTltle navBtn {{ request()->routeIs('award') ? 'active' : '' }}">
                                            جائزه الدوله التقديرية
                                        </v-btn>
                                    </a>
                                </v-col>

                                <v-col cols="12" sm="auto" class="ma-0 pa-0 justify-center align-center">
                                    <a href="{{ route('biography') }}" class="link">
                                        <v-btn text class="navTltle navBtn {{ request()->routeIs('biography') ? 'active' : '' }}">
                                            السيره الذاتية
                                        </v-btn>
                                    </a>
                                </v-col>
                            </v-col>

                            <v-col md="1" class="pr-16 ma-0 d-flex justify-center">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('assets/Photos/home/logo.png') }}" alt="logo" class="navLogo" />
                                </a>
                            </v-col>
                        </v-row>
                    </v-row>
                </v-container>
            </v-app-bar>

            <!-- Navigation Drawer for Mobile -->
            <v-navigation-drawer v-model="drawer" app temporary>
                <v-list dense>
                    <v-list-item link>
                        <a href="{{ route('biography') }}">
                            <v-list-item-title>
                                <v-btn text class="navTltle drawerBtn {{ request()->routeIs('biography') ? 'active' : '' }}">
                                    السيره الذاتية
                                </v-btn>
                            </v-list-item-title>
                        </a>
                    </v-list-item>

                    <v-list-item link>
                        <a href="{{ route('award') }}">
                            <v-list-item-title>
                                <v-btn text class="navTltle drawerBtn {{ request()->routeIs('award') ? 'active' : '' }}">
                                    جائزه الدوله التقديرية
                                </v-btn>
                            </v-list-item-title>
                        </a>
                    </v-list-item>

                    <v-list-item link>
                        <a href="{{ route('journalism') }}">
                            <v-list-item-title>
                                <v-btn text class="navTltle drawerBtn {{ request()->routeIs('journalism') ? 'active' : '' }}">
                                    الصحافه المحلية
                                </v-btn>
                            </v-list-item-title>
                        </a>
                    </v-list-item>

                    <v-list-item link>
                        <a href="{{ route('ar-journalism') }}">
                            <v-list-item-title>
                                <v-btn text class="navTltle drawerBtn {{ request()->routeIs('ar-journalism') ? 'active' : '' }}">
                                    الصحافه العربية
                                </v-btn>
                            </v-list-item-title>
                        </a>
                    </v-list-item>

                    <v-list-item link>
                        <a href="{{ route('videos') }}">
                            <v-list-item-title>
                                <v-btn text class="navTltle drawerBtn {{ request()->routeIs('videos') ? 'active' : '' }}">
                                    الفيديو
                                </v-btn>
                            </v-list-item-title>
                        </a>
                    </v-list-item>

                    <v-list-item link>
                        <a href="{{ route('images') }}">
                            <v-list-item-title>
                                <v-btn text class="navTltle drawerBtn {{ request()->routeIs('images') ? 'active' : '' }}">
                                    البوم الصور
                                </v-btn>
                            </v-list-item-title>
                        </a>
                    </v-list-item>

                    <v-list-item link>
                        <a href="{{ route('guestbook') }}">
                            <v-list-item-title>
                                <v-btn text class="navTltle drawerBtn {{ request()->routeIs('guestbook') ? 'active' : '' }}">
                                    سجل الزوار
                                </v-btn>
                            </v-list-item-title>
                        </a>
                    </v-list-item>

                    <v-list-item class="admin">
                        <v-btn class="navTltle drawerBtn">
                            <a class="text-color-white" href="https://dashboard.abdulaziznaser.com/" target="_blank">
                                Admin
                            </a>
                        </v-btn>
                    </v-list-item>
                </v-list>
            </v-navigation-drawer>

            <!-- Main Content -->
            <v-main>
                <div class="page-container">
                    <div class="content-wrapper">
                        @yield('content')
                    </div>

                    <!-- Footer -->
                    <div class="footer">
                        <v-footer color="#eedfb6">
                            <div class="footerText">هذا الموقع إهداء للفنان وليس الموقع الرسمي</div>
                        </v-footer>
                    </div>
                </div>
            </v-main>
        </v-app>
    </div>

    <!-- Vue & Vuetify JS -->
    <script src="https://cdn.jsdelivr.net/npm/vue@2.x/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.js"></script>

    <script>
        new Vue({
            el: '#app',
            vuetify: new Vuetify({
                rtl: true,
            }),
            data: {
                drawer: false,
            }
        });
    </script>

    @yield('scripts')
</body>

</html>