
    <footer class="bg-white border-top py-3 px-4 mt-auto" style="border-color: rgba(0, 114, 103, 0.12) !important;">
        <div class="container-fluid px-0">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">

                <!-- Left: Copyright & System Name -->
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <span class="d-inline-block rounded-circle"
                        style="width: 8px; height: 8px; background: var(--primary-gradient);"></span>
                    <span>&copy; {{ date('Y') }} <strong style="color: var(--dark-teal);">Library Hub</strong> Management
                        System. All rights reserved.</span>
                </div>

                <!-- Right: Quick Footer Links -->
                <ul class="nav align-items-center gap-3 small mb-0">
                    <li class="nav-item">
                        <a href="#" class="text-decoration-none text-muted footer-link">User Guide</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="text-decoration-none text-muted footer-link">Privacy Policy</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="text-decoration-none text-muted footer-link">Technical Support</a>
                    </li>
                </ul>

            </div>
        </div>
    </footer>

    @push('styles')
        <style>
            .footer-link {
                transition: color 0.2s ease;
            }

            .footer-link:hover {
                color: var(--dark-teal) !important;
                font-weight: 600;
            }
        </style>
    @endpush

