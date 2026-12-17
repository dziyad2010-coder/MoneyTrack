
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'MoneyTrack') - Personal Finance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1E40AF;
            --primary-light: #DBEAFE;
            --sidebar-bg: #FFFFFF;
            --page-bg: #FFFFFF;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --border-color: #E2E8F0;
        }

        body {
            background: #FFFFFF !important;
            color: var(--text-main);
        }

        .sidebar {
            background: #FFFFFF !important;
            border-right: 1px solid var(--border-color);
            color: var(--text-main) !important;
        }

        .brand {
            color: var(--primary-dark) !important;
            font-weight: 800;
        }

        .brand span {
            color: var(--primary) !important;
        }

        .menu-label {
            color: var(--text-muted) !important;
        }

        .sidebar .nav-link {
            color: #475569 !important;
            border-radius: 10px;
            transition: 0.2s ease;
        }

        .sidebar .nav-link:hover {
            background: var(--primary-light) !important;
            color: var(--primary-dark) !important;
        }

        .sidebar .nav-link.active {
            background: var(--primary) !important;
            color: #FFFFFF !important;
        }

        .main-content {
            background: #FFFFFF !important;
        }

        .topbar {
            background: #FFFFFF !important;
            border-bottom: 1px solid var(--border-color);
        }

        .page-title {
            color: var(--text-main) !important;
        }

        .page-subtitle {
            color: var(--text-muted) !important;
        }

        .profile-avatar {
            background: var(--primary) !important;
            color: #FFFFFF !important;
        }

        .mobile-menu-btn {
            background: var(--primary-light) !important;
            color: var(--primary-dark) !important;
            border: 1px solid #BFDBFE !important;
        }

        .sidebar .mt-auto > div {
            background: #EFF6FF !important;
            border: 1px solid #DBEAFE;
            color: var(--text-main);
        }

        .sidebar .text-secondary {
            color: var(--text-muted) !important;
        }

        .btn-primary,
        .btn-warning {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #FFFFFF !important;
        }

        .btn-primary:hover,
        .btn-warning:hover {
            background: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #FFFFFF;
        }

        .card,
        .panel,
        .stat-card {
            background: #FFFFFF !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 14px;
            color: var(--text-main);
        }

        .card-header {
            background: #FFFFFF !important;
        }

        .table {
            --bs-table-bg: #FFFFFF;
            --bs-table-color: #1E293B;
            --bs-table-hover-bg: #EFF6FF;
            --bs-table-border-color: #E2E8F0;
        }

        .table thead th {
            color: #334155;
            background: #EFF6FF;
        }

        .form-control,
        .form-select {
            background-color: #FFFFFF;
            color: #1E293B;
            border-color: #CBD5E1;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .text-muted,
        .text-secondary {
            color: #64748B !important;
        }

        a {
            --bs-link-color: var(--primary);
        }

        hr {
            border-color: #E2E8F0 !important;
        }

        @media (max-width: 768px) {
            .main-content {
                background: #FFFFFF !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            Money<span>Track.</span>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="{{ route('transactions.index') }}"
               class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                Transaksi
            </a>

            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                Kategori
            </a>

            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i>
                Laporan
            </a>
        </nav>

        <div class="menu-label">PREFERENSI</div>

      
        <a href="{{ route('settings.index') }}"
         class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            Pengaturan
        </a>


        <div class="mt-auto pt-4">

            @auth
                <div class="p-3 rounded-3">

                    <div class="d-flex align-items-center gap-2">

                        <div class="profile-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-bold small text-truncate">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="text-secondary text-truncate" style="font-size:11px">
                                {{ auth()->user()->email }}
                            </div>
                        </div>

                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf

                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Keluar
                        </button>
                    </form>

                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary w-100">
                    Login MoneyTrack
                </a>
            @endauth

        </div>

    </aside>

    <main class="main-content">

        <div class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="mobile-menu-btn" id="menuToggle">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div>
                    <h1 class="page-title">
                        @yield('heading', 'Dashboard')
                    </h1>

                    <div class="page-subtitle">
                        @auth
                            Selamat datang, {{ auth()->user()->name }}
                        @else
                            Selamat datang di MoneyTrack
                        @endauth
                    </div>
                </div>

            </div>

            @auth
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endauth

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')

</body>
</html>
