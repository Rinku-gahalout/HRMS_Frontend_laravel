<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/faicon 2.png') }}">
    <link rel="shortcut icon" href="{{ asset('img/faicon 2.png') }}">

    {{-- ALL themes (CSS, date rules, weather, animated scenes) live in theme.blade.php --}}
    @include('frontend.layouts.theme')

    <style>
        /* =========================
           LAYOUT ONLY (no theme code here)
        ========================= */

        body {
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;

            background: var(--bg);
            color: var(--text);

            transition: background .3s ease, color .3s ease;
        }

        .content-wrapper {
            display: flex;
            flex: 1;
            min-width: 0;
        }

        .sidebar {
            width: 250px;
            flex-shrink: 0;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 20px;
            background: var(--bg);
            color: var(--text);
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Header (menu button, logo, weather, scene menu, theme selector) -->
    {{-- In header.blade.php add:
         scene menu : <li data-scene="halloween">🎃 Halloween</li>
         theme list : <option value="halloween">🎃 Halloween</option> --}}
    @include('frontend.partial.header')

    <!-- Sidebar + Main Content -->
    <div class="content-wrapper">

        <!-- Sidebar (its root element must have id="mainSidebar") -->
        @include('frontend.layouts.sidebar')

        <!-- Main Content -->
        <div class="main-content">
            @yield('content')
        </div>

    </div>

    @stack('scripts')

</body>

</html>