
<nav class="navbar navbar-expand-lg fixed-top bg-white border-bottom" style="height: var(--navbar-height); border-color: rgba(0, 114, 103, 0.12) !important; z-index: 1030;">
    <div class="container-fluid px-3 px-lg-4">

        <!-- Left Section: Mobile Sidebar Toggle + Brand Logo + Project Name -->
        <div class="d-flex align-items-center gap-3">
            <!-- Mobile Sidebar Toggle Button -->
            <button class="btn btn-light d-lg-none border-0 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" style="color: var(--dark-teal);">
                <i class="bi bi-list fs-4"></i>
            </button>

            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="{{ url('/') }}">
                <div class="d-flex align-items-center justify-content-center rounded-3 text-white shadow-sm" style="width: 40px; height: 40px; background: var(--primary-gradient);">
                    <i class="bi bi-book-half fs-5"></i>
                </div>
                <div class="d-flex flex-column">
                    <span class="fw-bold lh-1" style="color: var(--dark-teal); font-size: 1.15rem;">Library Hub</span>
                    <small class="text-muted" style="font-size: 0.72rem;">Management System</small>
                </div>
            </a>

            <!-- Divider -->
            <div class="vr d-none d-md-block mx-1" style="height: 28px; opacity: 0.15;"></div>

            <!-- Project Name -->
            <div class="d-none d-md-flex flex-column">
                <span class="fw-semibold text-dark lh-1" style="font-size: 0.95rem;">@yield('project_name', 'Central Library')</span>
                <small class="text-muted" style="font-size: 0.72rem;">Admin Workspace</small>
            </div>
        </div>

        <!-- Center Section: Global Search Bar -->
        <div class="d-none d-md-flex flex-grow-1 justify-content-center mx-4" style="max-width: 440px;">
            <form action="#" method="GET" class="w-100 position-relative">
                <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted" style="left: 14px; font-size: 0.9rem;"></i>
                <input type="text" name="search" class="form-control border-0 rounded-pill ps-5 pe-3 py-2"
                       placeholder="Search books, borrowers, ISBN..."
                       style="background-color: var(--main-white); font-size: 0.88rem;">
            </form>
        </div>

        <!-- Right Section: Quick Icons & User Profile -->
        <div class="d-flex align-items-center gap-2 gap-sm-3">

            <!-- Notifications Dropdown -->
            <div class="dropdown">
                <button class="btn btn-light position-relative rounded-circle p-2 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 38px; height: 38px; background-color: var(--main-white);">
                    <i class="bi bi-bell" style="color: var(--dark-teal);"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="width: 280px; border-radius: 12px;">
                    <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                        <span class="fw-bold small">Notifications</span>
                        <span class="badge rounded-pill" style="background-color: var(--light-teal); color: var(--dark-teal);">3 New</span>
                    </li>
                    <li><a class="dropdown-item py-2 small" href="#"><i class="bi bi-clock-history text-warning me-2"></i>Overdue book alert</a></li>
                    <li><a class="dropdown-item py-2 small" href="#"><i class="bi bi-journal-plus text-success me-2"></i>New borrow request</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item text-center small fw-semibold" style="color: var(--dark-teal);" href="{{ route('notifications.index') }}">View all notifications</a></li>
                </ul>
            </div>

            <!-- Language Switcher Icon -->
            <button class="btn btn-light rounded-circle p-2 border-0 d-none d-sm-flex align-items-center justify-content-center" type="button" title="Switch Language" style="width: 38px; height: 38px; background-color: var(--main-white); color: var(--dark-teal);">
                <i class="bi bi-translate"></i>
            </button>

            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle ps-2 py-1 rounded-pill" data-bs-toggle="dropdown" aria-expanded="false" style="color: #1e293b;">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-bold lh-1" style="font-size: 0.88rem;">{{ Auth::user()->name ?? 'Admin User' }}</div>
                        <small class="text-muted" style="font-size: 0.72rem;">Librarian</small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width: 38px; height: 38px; background: var(--primary-gradient);">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="min-width: 200px; border-radius: 12px;">
                    <li>
                        <a class="dropdown-item py-2 d-flex align-items-center gap-2 small" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-circle" style="color: var(--dark-teal);"></i> My Profile
                        </a>
                    </li>

                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 d-flex align-items-center gap-2 small text-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>

