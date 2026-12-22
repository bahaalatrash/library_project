<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Hub | Management System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --main-white: #EFEFEF;
            --dark-teal: #007267;
            --soft-mint: #8AD5C3;
            --primary-gradient: linear-gradient(135deg, #007267, #8AD5C3);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--main-white);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .library-card {
            background-color: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(0, 114, 103, 0.08);
            box-shadow: 0 10px 30px rgba(0, 114, 103, 0.06);
        }

        .btn-teal {
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
        }

        .btn-teal:hover {
            color: #ffffff;
            opacity: 0.94;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--primary-gradient);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .feature-chip {
            background-color: var(--main-white);
            border-radius: 14px;
            padding: 1rem;
            height: 100%;
        }

        .hero-panel {
            background: var(--primary-gradient);
            border-radius: 18px;
            color: #ffffff;
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .glass-stat {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 14px;
            padding: 1rem;
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <nav class="py-3">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-3">
                <span class="brand-mark shadow-sm">
                    <i class="bi bi-book-half"></i>
                </span>
                <div>
                    <div class="fw-bold lh-1" style="color: var(--dark-teal); font-size: 1.05rem;">Library Hub</div>
                    <small class="text-muted">Management System</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                        class="btn btn-sm btn-teal rounded-3 px-3 py-2 fw-semibold">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                            class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none"
                            style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                            Log in
                        </a>
                    @else
                        <a href="{{ url('/dashboard') }}"
                            class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none"
                            style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                            Dashboard
                        </a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="btn btn-sm btn-teal rounded-3 px-3 py-2 fw-semibold">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-auto py-4 py-lg-5">
        <div class="library-card p-4 p-lg-5">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-12 col-lg-7">
                    <span class="badge rounded-pill px-3 py-2 fw-semibold mb-3"
                        style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                        <i class="bi bi-journal-check me-1"></i> Central Library Portal
                    </span>

                    <h1 class="fw-extrabold mb-3" style="color: var(--dark-teal); font-size: clamp(2rem, 4vw, 2.85rem); line-height: 1.15;">
                        Organize books, borrowers, and borrow requests in one place.
                    </h1>

                    <p class="text-muted mb-4" style="font-size: 1rem; line-height: 1.7;">
                        Streamline catalogue tracking, status updates, payment verification, and member profiles
                        with a clean workspace built for librarians and administrators.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @auth
                            <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                                class="btn btn-teal rounded-3 px-4 py-2.5 fw-semibold">
                                Open Dashboard <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @else
                            <a href="{{ Route::has('login') ? route('login') : url('/dashboard') }}"
                                class="btn btn-teal rounded-3 px-4 py-2.5 fw-semibold">
                                Go to Workspace <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endauth

                        <a href="{{ Route::has('borrow-requests.index') ? route('borrow-requests.index') : url('/borrow-requests') }}"
                            class="btn rounded-3 px-4 py-2.5 fw-semibold text-decoration-none"
                            style="background-color: var(--main-white); color: var(--dark-teal);">
                            Borrow Requests
                        </a>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-4">
                            <div class="feature-chip">
                                <i class="bi bi-collection fs-5 mb-2 d-block" style="color: var(--dark-teal);"></i>
                                <div class="fw-bold small text-dark">Catalogue & Stock</div>
                                <div class="text-muted small">Track editions and availability</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="feature-chip">
                                <i class="bi bi-arrow-left-right fs-5 mb-2 d-block" style="color: var(--dark-teal);"></i>
                                <div class="fw-bold small text-dark">Borrow Workflow</div>
                                <div class="text-muted small">Preparing, sent, and paid states</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="feature-chip">
                                <i class="bi bi-people fs-5 mb-2 d-block" style="color: var(--dark-teal);"></i>
                                <div class="fw-bold small text-dark">Member Profiles</div>
                                <div class="text-muted small">History and contact details</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="hero-panel shadow-sm">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-semibold small text-uppercase" style="letter-spacing: 0.08em; opacity: 0.9;">
                                    Workspace Snapshot
                                </span>
                                <span class="badge rounded-pill bg-white text-dark px-3 py-1 fw-semibold">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem; color: var(--dark-teal);"></i>
                                    Online
                                </span>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="glass-stat">
                                        <div class="small opacity-75">Status Flow</div>
                                        <div class="fw-bold fs-5 mt-1">3 Stages</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="glass-stat">
                                        <div class="small opacity-75">Payments</div>
                                        <div class="fw-bold fs-5 mt-1">Tracked</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="glass-stat">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-shield-check fs-3"></i>
                                <div>
                                    <div class="fw-bold">Role-Aware Management</div>
                                    <div class="small opacity-90">Separate admin oversight from member records and loan histories.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-3">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
            <div>&copy; {{ date('Y') }} <strong style="color: var(--dark-teal);">Library Hub</strong> Management System.</div>
            <div>Central Library Workspace</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
