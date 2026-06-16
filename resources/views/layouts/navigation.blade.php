<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-archive me-2"></i>SIMFONI
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door me-1"></i>Dashboard
                    </a>
                </li>

                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAuditor() || auth()->user()->isOperatorOpd())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('opd.*') ? 'active' : '' }}" href="{{ route('opd.index') }}">
                        <i class="bi bi-building me-1"></i>Data OPD
                    </a>
                </li>
                @endif

                @if(auth()->user()->isSuperAdmin() || auth()->user()->isOperatorOpd() || auth()->user()->isAuditor())
                @php
                    $periodeAktifNav = \App\Models\PeriodeEvaluasi::where('status', '!=', 'SELESAI')
                        ->where('status', '!=', 'PERSIAPAN')
                        ->latest('tahun')->first();
                @endphp
                @if($periodeAktifNav)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('evaluasi.*') ? 'active' : '' }}" href="{{ route('evaluasi.index', $periodeAktifNav) }}">
                        <i class="bi bi-pencil-square me-1"></i>Evaluasi
                    </a>
                </li>
                @endif
                @endif

                @if(auth()->user()->isSuperAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('instrumen.*') ? 'active' : '' }}" href="{{ route('instrumen.index') }}">
                        <i class="bi bi-clipboard-check me-1"></i>Instrumen ASKI
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('users.*') || request()->routeIs('periode.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-gear me-1"></i>Pengaturan
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('users.index') }}">
                                <i class="bi bi-people me-2"></i>Manajemen User
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('periode.index') }}">
                                <i class="bi bi-calendar-range me-2"></i>Periode Evaluasi
                            </a>
                        </li>
                    </ul>
                </li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a class="d-flex align-items-center gap-2 text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="d-none d-md-block">
                            <div style="font-size: 0.875rem; font-weight: 500;">{{ auth()->user()->name }}</div>
                            <div style="font-size: 0.75rem; opacity: 0.8;">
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
        </div>
    </div>
</nav>
