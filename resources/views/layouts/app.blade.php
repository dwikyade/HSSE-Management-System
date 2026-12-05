<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HSSE Management System')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hsse-theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<a href="#mainContent" class="hsse-skip-link">Lewati ke konten utama</a>
<div class="d-flex">
    @auth
    <aside class="hsse-sidebar d-flex flex-column" id="appSidebar" aria-label="Navigasi Utama">
        <div class="hsse-sidebar-brand d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                <img src="{{ asset('images/hsse-logo.png') }}" alt="Logo HSSE" class="rounded-2 bg-white p-1" style="width: 38px; height: 38px; object-fit: contain;">
                <div>
                    <div class="fw-bold lh-1">HSSE System</div>
                    <small class="text-secondary" style="font-size: 11px;">Operasional &amp; K3LH</small>
                </div>
            </a>
            <button type="button" class="btn btn-sm text-white d-lg-none" onclick="document.getElementById('appSidebar').classList.remove('show')" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="flex-grow-1 hsse-sidebar-nav py-2">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2" aria-hidden="true"></i> <span>Dashboard</span>
            </a>

            @canany(['daily_work_plan.view', 'manpower.view'])
            <div class="hsse-sidebar-section">Operasional Harian</div>
            @endcanany
            @can('daily_work_plan.view')
            <a href="{{ route('daily-work-plans.index') }}" class="nav-link {{ request()->routeIs('daily-work-plans.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check" aria-hidden="true"></i> <span>Daily Work Plan</span>
            </a>
            @endcan
            @can('manpower.view')
            <a href="{{ route('manpower.index') }}" class="nav-link {{ request()->routeIs('manpower.*') ? 'active' : '' }}">
                <i class="bi bi-people" aria-hidden="true"></i> <span>Manpower</span>
            </a>
            @endcan

            @canany(['permit.view', 'jsa.view', 'hira.view'])
            <div class="hsse-sidebar-section">Izin Kerja &amp; Risiko</div>
            @endcanany
            @can('permit.view')
            <a href="{{ route('permits.index') }}" class="nav-link {{ request()->routeIs('permits.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-check" aria-hidden="true"></i> <span>Permit / Izin Kerja</span>
            </a>
            @endcan
            @can('jsa.view')
            <a href="{{ route('jsas.index') }}" class="nav-link {{ request()->routeIs('jsas.*') ? 'active' : '' }}">
                <i class="bi bi-list-task" aria-hidden="true"></i> <span>Job Safety Analysis</span>
            </a>
            @endcan
            @can('hira.view')
            <a href="{{ route('hiras.index') }}" class="nav-link {{ request()->routeIs('hiras.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i> <span>HIRA</span>
            </a>
            @endcan

            @canany(['inspection.view', 'finding.view', 'observation.view'])
            <div class="hsse-sidebar-section">Pengendalian Lapangan</div>
            @endcanany
            @can('observation.view')
            <a href="{{ route('observations.index') }}" class="nav-link {{ request()->routeIs('observations.*') ? 'active' : '' }}">
                <i class="bi bi-eye" aria-hidden="true"></i> <span>Safety Observation</span>
            </a>
            @endcan
            @can('finding.view')
            <a href="{{ route('findings.index') }}" class="nav-link {{ request()->routeIs('findings.*') ? 'active' : '' }}">
                <i class="bi bi-wrench-adjustable" aria-hidden="true"></i> <span>Temuan &amp; CA</span>
            </a>
            @endcan
            @can('inspection.view')
            <a href="{{ route('inspections.index') }}" class="nav-link {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-check" aria-hidden="true"></i> <span>Inspeksi Peralatan</span>
            </a>
            @endcan

            @canany(['activity.view', 'ppe.view'])
            <div class="hsse-sidebar-section">Program &amp; APD</div>
            @endcanany
            @can('activity.view')
            <a href="{{ route('safety-activities.index') }}" class="nav-link {{ request()->routeIs('safety-activities.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone" aria-hidden="true"></i> <span>Safety Activity</span>
            </a>
            @endcan
            @can('ppe.view')
            <a href="{{ route('ppe.index') }}" class="nav-link {{ request()->routeIs('ppe.*') ? 'active' : '' }}">
                <i class="bi bi-shield-plus" aria-hidden="true"></i> <span>PPE Management</span>
            </a>
            @endcan

            @can('master.view')
            <div class="hsse-sidebar-section">Master Data</div>
            <a href="{{ route('master.companies') }}" class="nav-link {{ request()->routeIs('master.companies') ? 'active' : '' }}">
                <i class="bi bi-building" aria-hidden="true"></i> <span>Perusahaan</span>
            </a>
            <a href="{{ route('master.areas') }}" class="nav-link {{ request()->routeIs('master.areas') ? 'active' : '' }}">
                <i class="bi bi-geo-alt" aria-hidden="true"></i> <span>Area &amp; Lokasi</span>
            </a>
            <a href="{{ route('master.workers') }}" class="nav-link {{ request()->routeIs('master.workers') ? 'active' : '' }}">
                <i class="bi bi-person-badge" aria-hidden="true"></i> <span>Pekerja &amp; SIO</span>
            </a>
            <a href="{{ route('master.equipment') }}" class="nav-link {{ request()->routeIs('master.equipment') ? 'active' : '' }}">
                <i class="bi bi-truck" aria-hidden="true"></i> <span>Peralatan</span>
            </a>
            <a href="{{ route('master.work-types') }}" class="nav-link {{ request()->routeIs('master.work-types') ? 'active' : '' }}">
                <i class="bi bi-tags" aria-hidden="true"></i> <span>Jenis Pekerjaan</span>
            </a>
            @endcan

            @role('Administrator')
            <div class="hsse-sidebar-section">Administrasi</div>
            <a href="{{ route('master.users') }}" class="nav-link {{ request()->routeIs('master.users') ? 'active' : '' }}">
                <i class="bi bi-person-gear" aria-hidden="true"></i> <span>Akun &amp; Role</span>
            </a>
            <a href="{{ route('master.settings') }}" class="nav-link {{ request()->routeIs('master.settings') ? 'active' : '' }}">
                <i class="bi bi-sliders" aria-hidden="true"></i> <span>Pengaturan HSSE</span>
            </a>
            <a href="{{ route('master.activity-logs') }}" class="nav-link {{ request()->routeIs('master.activity-logs') ? 'active' : '' }}">
                <i class="bi bi-clock-history" aria-hidden="true"></i> <span>Audit Trail</span>
            </a>
            @endrole
        </nav>
    </aside>
    <div class="hsse-sidebar-backdrop" onclick="document.getElementById('appSidebar').classList.remove('show')"></div>
    @endauth

    <div class="flex-grow-1 d-flex flex-column min-vh-100 hsse-main-shell">
        @auth
        <header class="hsse-topbar d-flex justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary d-lg-none" onclick="document.getElementById('appSidebar').classList.toggle('show')" aria-label="Buka menu navigasi">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="mb-0 fw-bold fs-6 text-dark">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('public.observation.create') }}" target="_blank" class="btn btn-outline-secondary d-none d-md-inline-flex">
                    <i class="bi bi-camera" aria-hidden="true"></i> <span>Lapor Observasi</span>
                </a>
                @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                <div class="dropdown">
                    <button class="btn btn-outline-secondary position-relative" data-bs-toggle="dropdown" aria-label="Notifikasi">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadCount }}</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border" style="width: 320px;">
                        <li class="dropdown-header d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-dark">Notifikasi</span>
                            <a href="{{ route('notifications.index') }}" class="text-decoration-none small">Lihat semua</a>
                        </li>
                        @forelse(auth()->user()->unreadNotifications->take(5) as $notif)
                            <li>
                                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item small text-wrap py-2 border-bottom">
                                        <div class="fw-semibold text-dark">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                                        <div class="text-muted">{{ $notif->data['message'] ?? '' }}</div>
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="dropdown-item text-muted small text-center py-3">Tidak ada notifikasi baru</li>
                        @endforelse
                    </ul>
                </div>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                        <span class="hsse-badge hsse-badge-info d-none d-sm-inline-flex">{{ auth()->user()->getRoleNames()->first() }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border">
                        <li class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</li>
                        <li class="dropdown-item-text small fw-semibold">{{ auth()->user()->getRoleNames()->first() }}</li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger" data-no-loading="true">
                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar Akun
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        @endauth

        <main id="mainContent" tabindex="-1" class="p-3 p-md-4 flex-grow-1">
            @yield('breadcrumbs')
            <x-alert-flash />
            @yield('content')
        </main>

        @auth
        {{-- Thumb-reachable Mobile Bottom Bar --}}
        <nav class="hsse-mobile-nav d-lg-none" aria-label="Navigasi Cepat Mobile">
            <a href="{{ route('dashboard') }}" class="hsse-mobile-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                <span>Beranda</span>
            </a>
            @can('finding.view')
            <a href="{{ route('findings.index') }}" class="hsse-mobile-nav-item {{ request()->routeIs('findings.*') ? 'active' : '' }}">
                <i class="bi bi-wrench-adjustable" aria-hidden="true"></i>
                <span>Temuan</span>
            </a>
            @elsecan('permit.view')
            <a href="{{ route('permits.index') }}" class="hsse-mobile-nav-item {{ request()->routeIs('permits.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-check" aria-hidden="true"></i>
                <span>Permit</span>
            </a>
            @endcan
            <a href="{{ route('public.observation.create') }}" class="hsse-mobile-nav-item hsse-mobile-nav-report">
                <i class="bi bi-camera-fill" aria-hidden="true"></i>
                <span>Lapor</span>
            </a>
            @can('inspection.view')
            <a href="{{ route('inspections.index') }}" class="hsse-mobile-nav-item {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-check" aria-hidden="true"></i>
                <span>Inspeksi</span>
            </a>
            @endcan
            <button type="button" class="hsse-mobile-nav-item border-0 bg-transparent" onclick="document.getElementById('appSidebar').classList.toggle('show')">
                <i class="bi bi-grid" aria-hidden="true"></i>
                <span>Menu</span>
            </button>
        </nav>
        @endauth
    </div>
</div>

<x-confirm-modal />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script src="{{ asset('js/hsse-ui.js') }}"></script>
@stack('scripts')
</body>
</html>
