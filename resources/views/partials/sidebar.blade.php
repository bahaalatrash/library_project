<!-- Desktop Fixed Sidebar -->
<aside class="library-sidebar d-none d-lg-flex flex-column justify-content-between p-3">
    <div>
        <div class="sidebar-section-label mt-1">Main Menu</div>
        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="sidebar-nav-link active">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('books.index') }}" class="sidebar-nav-link">
                <i class="bi bi-journal-bookmark-fill"></i>
                <div>
                    <div class="lh-1">Books</div>
                    <small class="opacity-75" style="font-size: 0.7rem;">Catalogue & Stock</small>
                </div>
            </a>

            <a href="{{ route('users.index') }}" class="sidebar-nav-link">
                <i class="bi bi-people-fill"></i>
                <div>
                    <div class="lh-1">Borrowers</div>
                    <small class="opacity-75" style="font-size: 0.7rem;">Members & Users</small>
                </div>
            </a>

            <a href="{{ route('borrow-requests.index') }}" class="sidebar-nav-link">
                <i class="bi bi-arrow-left-right"></i>
                <div class="flex-grow-1">
                    <div class="lh-1">Requests</div>
                    <small class="opacity-75" style="font-size: 0.7rem;">Borrow & Return</small>
                </div>
                <span class="badge rounded-pill" style="background-color: var(--light-teal); color: var(--dark-teal); font-size: 0.72rem;">45</span>
            </a>
        </nav>

        <div class="sidebar-section-label">Analytics & System</div>
        <nav class="nav flex-column">
            <a href="{{ route('reports.index') }}" class="sidebar-nav-link">
                <i class="bi bi-bar-chart-line-fill"></i>
                <div>
                    <div class="lh-1">Reports</div>
                    <small class="opacity-75" style="font-size: 0.7rem;">Usage & Logs</small>
                </div>
            </a>


        </nav>
    </div>

    <!-- Bottom Quick Status Card -->
    <div class="p-3 rounded-4 mt-4" style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.1);">
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background-color: var(--dark-teal);"></span>
            <span class="fw-bold small" style="color: var(--dark-teal);">System Online</span>
        </div>
        <p class="text-muted mb-0" style="font-size: 0.75rem; line-height: 1.4;">
            Library inventory & loan sync active.
        </p>
    </div>
</aside>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: var(--sidebar-width);">
    <div class="offcanvas-header border-bottom" style="height: var(--navbar-height);">
        <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
            <div class="d-flex align-items-center justify-content-center rounded-3 text-white" style="width: 36px; height: 36px; background: var(--primary-gradient);">
                <i class="bi bi-book-half"></i>
            </div>
            <span class="fw-bold" style="color: var(--dark-teal);">Library Hub</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
        <div>
            <div class="sidebar-section-label mt-1">Main Menu</div>
            <nav class="nav flex-column">
                <a href="#" class="sidebar-nav-link active">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="sidebar-nav-link">
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <span>Books</span>
                </a>
                <a href="#" class="sidebar-nav-link">
                    <i class="bi bi-people-fill"></i>
                    <span>Borrowers</span>
                </a>
                <a href="#" class="sidebar-nav-link">
                    <i class="bi bi-arrow-left-right"></i>
                    <span class="flex-grow-1">Requests</span>
                    <span class="badge rounded-pill" style="background-color: var(--light-teal); color: var(--dark-teal);">45</span>
                </a>
            </nav>

            <div class="sidebar-section-label">Analytics & System</div>
            <nav class="nav flex-column">
                <a href="" class="sidebar-nav-link">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    <span>Reports</span>
                </a>
                <a href="#" class="sidebar-nav-link">
                    <i class="bi bi-gear-fill"></i>
                    <span>Settings</span>
                </a>
            </nav>
        </div>
    </div>
</div>
