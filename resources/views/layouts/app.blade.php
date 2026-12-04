<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HSSE Management System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --hsse-sidebar-bg: #0f172a;
            --hsse-sidebar-hover: rgba(255, 255, 255, 0.08);
            --hsse-sidebar-active: #2563eb;
            --hsse-canvas: #f8fafc;
            --hsse-border: #e2e8f0;
        }
        body {
            background-color: var(--hsse-canvas);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }
        .sidebar {
            width: 264px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            flex-shrink: 0;
            box-shadow: 2px 0 12px rgba(15, 23, 42, 0.08);
        }
        .sidebar-brand {
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.55rem 0.9rem;
            border-radius: 8px;
            margin: 2px 12px;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link i { font-size: 1rem; opacity: 0.85; }
        .sidebar .nav-link:hover {
            background: var(--hsse-sidebar-hover);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: var(--hsse-sidebar-active);
            color: #fff;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.35);
        }
        .sidebar .nav-link.active i { opacity: 1; }
        .sidebar-section {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 16px 22px 6px;
        }
        .topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--hsse-border);
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .card {
            border: 1px solid var(--hsse-border);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            border-radius: 12px;
        }
        .card-header {
            border-bottom: 1px solid var(--hsse-border);
            padding: 0.85rem 1.15rem;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }
        .table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 600;
            background-color: #f1f5f9;
            border-bottom: 1px solid var(--hsse-border);
        }
        .stat-card {
            border: 1px solid var(--hsse-border);
            border-left-width: 4px !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        }
        .icon-box {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .btn { border-radius: 8px; font-weight: 500; }
        .form-control, .form-select { border-radius: 8px; border-color: #cbd5e1; }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .badge { font-weight: 500; padding: 0.4em 0.65em; border-radius: 6px; }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            z-index: 1040;
        }
        @media (max-width: 991.98px) {
            .sidebar { position: fixed; z-index: 1045; left: -264px; transition: left .25s ease; }
            .sidebar.show { left: 0; }
            .sidebar.show + .sidebar-backdrop { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    @auth
    <aside class="sidebar d-flex flex-column" id="appSidebar">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <div class="bg-warning text-dark rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="bi bi-shield-check fs-5"></i>
            </div>
            <div>
                <div class="fw-bold lh-1 fs-6">HSSE System</div>
                <small class="text-secondary" style="font-size: 0.72rem;">Integrated Safety Platform</small>
            </div>
        </div>
        <div class="flex-grow-1 overflow-auto py-2">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @can('daily_work_plan.view')
            <div class="sidebar-section">Operasional</div>
            <a href="{{ route('daily-work-plans.index') }}" class="nav-link {{ request()->routeIs('daily-work-plans.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Daily Work Plan
            </a>
            @endcan

            @can('manpower.view')
            <a href="{{ route('manpower.index') }}" class="nav-link {{ request()->routeIs('manpower.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Manpower Monitoring
            </a>
            @endcan

            @canany(['permit.view', 'jsa.view', 'hira.view'])
            <div class="sidebar-section">Izin Kerja & Risiko</div>
            @endcanany
            @can('permit.view')
            <a href="{{ route('permits.index') }}" class="nav-link {{ request()->routeIs('permits.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-check"></i> Permit / Izin Kerja
            </a>
            @endcan
            @can('jsa.view')
            <a href="{{ route('jsas.index') }}" class="nav-link {{ request()->routeIs('jsas.*') ? 'active' : '' }}">
                <i class="bi bi-list-task"></i> Job Safety Analysis
            </a>
            @endcan
            @can('hira.view')
            <a href="{{ route('hiras.index') }}" class="nav-link {{ request()->routeIs('hiras.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle"></i> HIRA
            </a>
            @endcan

            @canany(['inspection.view', 'finding.view', 'observation.view'])
            <div class="sidebar-section">Pengendalian Lapangan</div>
            @endcanany
            @can('inspection.view')
            <a href="{{ route('inspections.index') }}" class="nav-link {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-check"></i> Inspeksi Peralatan
            </a>
            @endcan
            @can('finding.view')
            <a href="{{ route('findings.index') }}" class="nav-link {{ request()->routeIs('findings.*') ? 'active' : '' }}">
                <i class="bi bi-wrench-adjustable"></i> Temuan & CA
            </a>
            @endcan
            @can('observation.view')
            <a href="{{ route('observations.index') }}" class="nav-link {{ request()->routeIs('observations.*') ? 'active' : '' }}">
                <i class="bi bi-eye"></i> Safety Observation
            </a>
            @endcan

            @canany(['activity.view', 'ppe.view'])
            <div class="sidebar-section">Program & APD</div>
            @endcanany
            @can('activity.view')
            <a href="{{ route('safety-activities.index') }}" class="nav-link {{ request()->routeIs('safety-activities.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i> Safety Activity
            </a>
            @endcan
            @can('ppe.view')
            <a href="{{ route('ppe.index') }}" class="nav-link {{ request()->routeIs('ppe.*') ? 'active' : '' }}">
                <i class="bi bi-shield-plus"></i> PPE Management
            </a>
            @endcan

            @can('master.view')
            <div class="sidebar-section">Master & Sistem</div>
            <a href="{{ route('master.companies') }}" class="nav-link {{ request()->routeIs('master.companies') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Perusahaan
            </a>
            <a href="{{ route('master.areas') }}" class="nav-link {{ request()->routeIs('master.areas') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i> Area & Lokasi
            </a>
            <a href="{{ route('master.workers') }}" class="nav-link {{ request()->routeIs('master.workers') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Pekerja & SIO
            </a>
            <a href="{{ route('master.equipment') }}" class="nav-link {{ request()->routeIs('master.equipment') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Peralatan
            </a>
            <a href="{{ route('master.work-types') }}" class="nav-link {{ request()->routeIs('master.work-types') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Jenis Pekerjaan
            </a>
            @endcan
            @role('Administrator')
            <a href="{{ route('master.users') }}" class="nav-link {{ request()->routeIs('master.users') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Akun & Role
            </a>
            <a href="{{ route('master.settings') }}" class="nav-link {{ request()->routeIs('master.settings') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> Pengaturan HSSE
            </a>
            <a href="{{ route('master.activity-logs') }}" class="nav-link {{ request()->routeIs('master.activity-logs') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Audit Trail
            </a>
            @endrole
        </div>
    </aside>
    <div class="sidebar-backdrop" onclick="document.getElementById('appSidebar').classList.remove('show')"></div>
    @endauth

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        @auth
        <header class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('appSidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-semibold text-dark fs-6">@yield('page_title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <a href="{{ route('public.observation.create') }}" target="_blank" class="btn btn-sm btn-warning text-dark d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-camera"></i> <span>Lapor Observasi</span>
                </a>
                @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border position-relative" data-bs-toggle="dropdown" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadCount }}</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3" style="width: 320px;">
                        <li class="dropdown-header d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-dark">Notifikasi</span>
                            <a href="{{ route('notifications.index') }}" class="text-decoration-none small">Lihat semua</a>
                        </li>
                        @forelse(auth()->user()->unreadNotifications->take(5) as $notif)
                            <li>
                                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                    @csrf
                                    <button class="dropdown-item small text-wrap py-2 border-bottom">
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
                    <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle text-primary"></i>
                        <span class="d-none d-md-inline fw-medium">{{ auth()->user()->name }}</span>
                        <span class="badge bg-primary-subtle text-primary">{{ auth()->user()->getRoleNames()->first() }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3">
                        <li class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        @endauth

        <main class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
