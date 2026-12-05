<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Panel')</title>

    <!-- Fonts -->
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}"
    >

    <!-- AdminLTE -->
    <link
        rel="stylesheet"
        href="{{ asset('css/adminlte.min.css') }}"
    >

    <!-- Application CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Employee.css') }}">
    <link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
    <link rel="stylesheet" href="{{ asset('css/announcement.css') }}">
    <link rel="stylesheet" href="{{ asset('css/company_policy.css') }}">
    <link rel="stylesheet" href="{{ asset('css/company.css') }}">
    <link rel="stylesheet" href="{{ asset('css/leaves.css') }}">
    <link rel="stylesheet" href="{{ asset('css/department.css') }}">
    <link rel="stylesheet" href="{{ asset('css/holidays.css') }}">
    <link rel="stylesheet" href="{{ asset('css/payroll_slip.css') }}">

    <style>
        :root {
            --sb-width: 240px;
            --sb-width-collapsed: 76px;
            --navbar-h: 60px;
        }

        html,
        body {
            height: 100%;
            transform: none !important;
        }

        body {
            overflow-x: hidden;
        }

        .content-wrapper {
            margin-left: var(--sb-width) !important;
            padding-top: var(--navbar-h) !important;
            min-height: 100vh;
            background: #F1F5F9;
            transition: margin-left .25s ease;
        }

        body.sidebar-collapsed .content-wrapper {
            margin-left: var(--sb-width-collapsed) !important;
        }

        @media (max-width: 991.98px) {
            .content-wrapper {
                margin-left: 0 !important;
            }
        }

        .content {
            padding: 16px;
        }

        @media (min-width: 768px) {
            .content {
                padding: 20px 24px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- Sidebar --}}
    @include('admin.layouts.sidebar')

    {{-- Navbar --}}
    @include('admin.layouts.navbar')

    {{-- Main Content --}}
    <div class="content-wrapper">
        <section class="content">
            @yield('content')
        </section>
    </div>

    {{-- Mobile Bottom Navigation --}}
    @include('admin.layouts.mobile-footer')

    <!-- JavaScript -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('js/adminlte.min.js') }}"></script>

    <script src="{{ asset('js/coustom.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const body = document.body;

            const toggleBtn = document.getElementById('sidebarToggle');
            const mobileToggleBtn = document.getElementById('mobileSidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            function isMobile() {
                return window.innerWidth < 992;
            }

            function toggleSidebar(event) {
                if (event) {
                    event.preventDefault();
                }

                if (isMobile()) {
                    body.classList.toggle('sidebar-mobile-open');
                } else {
                    body.classList.toggle('sidebar-collapsed');
                }
            }

            function closeMobileSidebar() {
                body.classList.remove('sidebar-mobile-open');
            }

            /*
             * Desktop navbar toggle
             */
            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }

            /*
             * Mobile header hamburger
             */
            if (mobileToggleBtn) {
                mobileToggleBtn.addEventListener('click', toggleSidebar);
            }

            /*
             * Sidebar overlay
             */
            if (overlay) {
                overlay.addEventListener('click', closeMobileSidebar);
            }

            /*
             * Close sidebar after selecting a menu item
             */
            document
                .querySelectorAll('.main-sidebar a')
                .forEach(function (link) {

                    link.addEventListener('click', function () {

                        if (isMobile()) {
                            closeMobileSidebar();
                        }

                    });

                });

            /*
             * Responsive state
             */
            window.addEventListener('resize', function () {

                if (!isMobile()) {

                    body.classList.remove('sidebar-mobile-open');

                } else {

                    body.classList.remove('sidebar-collapsed');

                }

            });

        });
    </script>

    @stack('scripts')

</body>
</html>