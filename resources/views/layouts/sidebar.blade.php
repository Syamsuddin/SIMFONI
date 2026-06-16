@php
    $user = auth()->user();
    $periodeAktifNav = \App\Models\PeriodeEvaluasi::where('status', '!=', 'SELESAI')
        ->where('status', '!=', 'PERSIAPAN')
        ->latest('tahun')->first();
@endphp

<aside class="sidebar" id="sidebar">
    {{-- Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}">
            <div class="brand-icon">
                <i class="bi bi-archive"></i>
            </div>
            <span>SIMFONI</span>
        </a>
        <small class="brand-subtitle">Monitoring Kearsipan</small>
    </div>

    {{-- Menu --}}
    <nav class="sidebar-nav">
        {{-- Dashboard (standalone) --}}
        <div class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </div>

        {{-- MENU UTAMA accordion --}}
        <div class="menu-group">
            <button class="menu-group-toggle {{ request()->routeIs('opd.*') ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse" data-bs-target="#menuUtama" type="button"
                    aria-expanded="{{ request()->routeIs('opd.*') ? 'true' : 'false' }}">
                <span><i class="bi bi-grid me-2"></i>Menu Utama</span>
                <i class="bi bi-chevron-down toggle-arrow"></i>
            </button>
            <div class="collapse {{ request()->routeIs('opd.*') ? 'show' : '' }}" id="menuUtama">
                <div class="menu-group-body">
                    @if($user->isSuperAdmin() || $user->isAuditor() || $user->isOperatorOpd())
                    <div class="menu-item {{ request()->routeIs('opd.*') ? 'active' : '' }}">
                        <a href="{{ route('opd.index') }}">
                            <i class="bi bi-building"></i>
                            <span>Data OPD</span>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- EVALUASI accordion --}}
        @if($periodeAktifNav)
        <div class="menu-group">
            <button class="menu-group-toggle {{ request()->routeIs('evaluasi.*') || request()->routeIs('penilaian.*') || request()->routeIs('score.*') ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse" data-bs-target="#menuEvaluasi" type="button"
                    aria-expanded="{{ request()->routeIs('evaluasi.*') || request()->routeIs('penilaian.*') ? 'true' : 'false' }}">
                <span><i class="bi bi-clipboard-data me-2"></i>Evaluasi</span>
                <i class="bi bi-chevron-down toggle-arrow"></i>
            </button>
            <div class="collapse {{ request()->routeIs('evaluasi.*') || request()->routeIs('penilaian.*') || request()->routeIs('score.*') ? 'show' : '' }}" id="menuEvaluasi">
                <div class="menu-group-body">
                    @if($user->isSuperAdmin() || $user->isOperatorOpd())
                    <div class="menu-item {{ request()->routeIs('evaluasi.*') ? 'active' : '' }}">
                        <a href="{{ route('evaluasi.index', $periodeAktifNav) }}">
                            <i class="bi bi-pencil-square"></i>
                            <span>Isi Evaluasi</span>
                        </a>
                    </div>
                    @endif

                    @if($user->isSuperAdmin() || $user->isAuditor())
                    <div class="menu-item {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                        <a href="{{ route('penilaian.index', $periodeAktifNav) }}">
                            <i class="bi bi-check2-square"></i>
                            <span>Penilaian</span>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- MASTER DATA accordion --}}
        @if($user->isSuperAdmin())
        <div class="menu-group">
            <button class="menu-group-toggle {{ request()->routeIs('instrumen.*') || request()->routeIs('periode.*') ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse" data-bs-target="#menuMaster" type="button"
                    aria-expanded="{{ request()->routeIs('instrumen.*') || request()->routeIs('periode.*') ? 'true' : 'false' }}">
                <span><i class="bi bi-database me-2"></i>Master Data</span>
                <i class="bi bi-chevron-down toggle-arrow"></i>
            </button>
            <div class="collapse {{ request()->routeIs('instrumen.*') || request()->routeIs('periode.*') ? 'show' : '' }}" id="menuMaster">
                <div class="menu-group-body">
                    <div class="menu-item {{ request()->routeIs('instrumen.*') ? 'active' : '' }}">
                        <a href="{{ route('instrumen.index') }}">
                            <i class="bi bi-journal-text"></i>
                            <span>Instrumen ASKI</span>
                        </a>
                    </div>
                    <div class="menu-item {{ request()->routeIs('periode.*') ? 'active' : '' }}">
                        <a href="{{ route('periode.index') }}">
                            <i class="bi bi-calendar-range"></i>
                            <span>Periode Evaluasi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- PENGATURAN accordion --}}
        <div class="menu-group">
            <button class="menu-group-toggle {{ request()->routeIs('users.*') ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse" data-bs-target="#menuSetting" type="button"
                    aria-expanded="{{ request()->routeIs('users.*') ? 'true' : 'false' }}">
                <span><i class="bi bi-gear me-2"></i>Pengaturan</span>
                <i class="bi bi-chevron-down toggle-arrow"></i>
            </button>
            <div class="collapse {{ request()->routeIs('users.*') ? 'show' : '' }}" id="menuSetting">
                <div class="menu-group-body">
                    <div class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}">
                            <i class="bi bi-people"></i>
                            <span>Manajemen User</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </nav>

    {{-- User Info (bottom) --}}
    <div class="sidebar-footer">
        <div class="sidebar-user-card">
            <div class="user-avatar sidebar-avatar">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="fw-semibold text-truncate">{{ $user->name }}</div>
                <div class="text-truncate sidebar-role">{{ str_replace('_', ' ', ucfirst($user->role)) }}</div>
            </div>
        </div>
    </div>
</aside>
