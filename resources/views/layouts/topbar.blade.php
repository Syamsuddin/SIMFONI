<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        {{-- Sidebar Toggle (mobile) --}}
        <button class="btn btn-link text-muted p-0 d-lg-none" id="sidebarToggle" type="button">
            <i class="bi bi-list fs-4"></i>
        </button>

        {{-- Page Title --}}
        <div>
            <h5 class="topbar-title mb-0">@yield('title', 'Dashboard')</h5>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        {{-- User Dropdown --}}
        <div class="dropdown">
            <a class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="d-none d-md-block">
                    <div class="fw-medium text-dark" style="font-size: 0.875rem;">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        {{ str_replace('_', ' ', ucfirst(auth()->user()->role)) }}
                    </div>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person me-2"></i>Profil
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
