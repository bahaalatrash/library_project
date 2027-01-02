<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Library Hub | Management System')</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
 
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5.3 LTR & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --main-white: #EFEFEF;
            --dark-teal: #007267;
            --light-teal: #8AD5C3;
            --primary-gradient: linear-gradient(135deg, #007267, #8AD5C3);
            --sidebar-width: 260px;
            --navbar-height: 70px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--main-white);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Wrapper for Sidebar + Main Area */
        .app-wrapper {
            display: flex;
            flex: 1;
            padding-top: var(--navbar-height);
        }

        /* Sidebar Styling */
        .library-sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            bottom: 0;
            background-color: #ffffff;
            border-right: 1px solid rgba(0, 114, 103, 0.12);
            z-index: 1020;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 12px;
            color: #475569;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }

        .sidebar-nav-link:hover {
            background-color: rgba(138, 213, 195, 0.22);
            color: var(--dark-teal);
        }

        .sidebar-nav-link.active {
            background: var(--primary-gradient);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 114, 103, 0.22);
        }

        .sidebar-nav-link.active i {
            color: #ffffff !important;
        }

        .sidebar-nav-link i {
            font-size: 1.15rem;
            color: var(--dark-teal);
            transition: color 0.2s ease;
        }

        .sidebar-section-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
            padding: 0 16px;
            margin: 16px 0 8px;
        }

        /* Main Content + Footer Container */
        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: var(--sidebar-width);
            min-height: calc(100vh - var(--navbar-height));
            transition: margin-left 0.3s ease;
        }

        .content-area {
            flex: 1;
            padding: 1.75rem;
        }

        /* Utility Classes for Flutter Theme Consistency */
        .bg-dark-teal {
            background-color: var(--dark-teal) !important;
        }

        .text-dark-teal {
            color: var(--dark-teal) !important;
        }

        .bg-light-teal {
            background-color: var(--light-teal) !important;
        }

        .bg-primary-gradient {
            background: var(--primary-gradient) !important;
        }

        .btn-teal {
            background-color: var(--dark-teal);
            border-color: var(--dark-teal);
            color: #ffffff;
            transition: all 0.2s ease;
        }

        .btn-teal:hover {
            background-color: #005a51;
            border-color: #005a51;
            color: #ffffff;
        }

        /* Card Styling matching the design */
        .library-card {
            background: #ffffff;
            border: 1px solid rgba(0, 114, 103, 0.08);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .footer-link {
            transition: color 0.2s ease;
        }

        .footer-link:hover {
            color: var(--dark-teal) !important;
            font-weight: 600;
        }

        @media (max-width: 991.98px) {
            .main-container {
                margin-left: 0;
            }

            .content-area {
                padding: 1.25rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    {{-- Top Navbar --}}
    @include('partials.navbar')

    <div class="app-wrapper">
        {{-- Left Sidebar --}}
        @include('partials.sidebar')

        {{-- Main Content & Footer --}}
        <div class="main-container">
            <main class="content-area">
                @yield('content')
            </main>
            @include('partials.firebase')
            @include('partials.footer')
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
