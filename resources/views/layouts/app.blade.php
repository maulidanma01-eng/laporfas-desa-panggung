@php
    $currentUser = auth()->user();
    $role = $currentUser?->role ?? 'warga';

    $menusByRole = [
        'warga' => [
            ['label' => 'Beranda', 'route' => 'warga.dashboard', 'active' => 'warga.dashboard'],
            ['label' => 'Buat Pengaduan', 'route' => 'warga.pengaduan.create', 'active' => 'warga.pengaduan.create'],
            ['label' => 'Status Laporan Saya', 'route' => 'warga.pengaduan.index', 'active' => ['warga.pengaduan.index', 'warga.pengaduan.show']],
            ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index'],
        ],
        'rt' => [
            ['label' => 'Dashboard', 'route' => 'rt.dashboard', 'active' => 'rt.dashboard'],
            ['label' => 'Verifikasi Masuk', 'route' => 'rt.verifikasi.index', 'active' => 'rt.verifikasi.*'],
            ['label' => 'Data Fasilitas', 'route' => null],
            ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index'],
        ],
        'kadus' => [
            ['label' => 'Dashboard', 'route' => 'kadus.dashboard', 'active' => 'kadus.dashboard'],
            ['label' => 'Verifikasi Masuk', 'route' => 'kadus.verifikasi.index', 'active' => 'kadus.verifikasi.*'],
            ['label' => 'Rekap RT', 'route' => null],
            ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index'],
        ],
        'kades' => [
            ['label' => 'Dashboard', 'route' => 'kades.dashboard', 'active' => 'kades.dashboard'],
            ['label' => 'Persetujuan & Penanganan', 'route' => 'kades.penanganan.index', 'active' => ['kades.penanganan.index', 'kades.penanganan.show']],
            ['label' => 'Monitoring Laporan', 'route' => 'kades.monitoring.index', 'active' => 'kades.monitoring.index'],
            ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index'],
            ['label' => 'Ekspor', 'route' => 'laporan.index', 'active' => 'laporan.*'],
        ],
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Master Wilayah', 'route' => 'admin.wilayah.index', 'active' => 'admin.wilayah.*'],
            ['label' => 'Master Fasilitas', 'route' => 'admin.fasilitas.index', 'active' => ['admin.fasilitas.*', 'admin.jenis-fasilitas.*']],
            ['label' => 'Kelola Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
            ['label' => 'Semua Pengaduan', 'route' => 'admin.pengaduan.index', 'active' => 'admin.pengaduan.*'],
            ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index'],
            ['label' => 'Ekspor', 'route' => 'laporan.index', 'active' => 'laporan.*'],
        ],
    ];

    $menuItems = $menusByRole[$role] ?? $menusByRole['warga'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $title ?? 'Dashboard') - LaporFas Desa Panggung</title>
    @stack('styles')
    <style>
        :root {
            --primary: #0f766e;
            --primary-dark: #115e59;
            --primary-soft: #ccfbf1;
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #475569;
            --danger: #dc2626;
            --danger-dark: #b91c1c;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        .app-shell {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease;
            z-index: 40;
        }
        .sidebar-brand {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        .brand-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        .brand-sub {
            font-size: 0.75rem;
            color: var(--muted);
            margin: 0;
        }
        .sidebar-nav {
            padding: 0.85rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            flex: 1;
        }
        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.6rem 0.85rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.925rem;
            font-weight: 500;
            color: var(--text);
            transition: background 0.15s ease, color 0.15s ease;
        }
        .nav-link:hover:not(.is-disabled) {
            background: #f1f5f9;
        }
        .nav-link.is-active {
            background: var(--primary-soft);
            color: var(--primary-dark);
            font-weight: 700;
        }
        .nav-link.is-disabled {
            color: #94a3b8;
            cursor: not-allowed;
        }
        .nav-soon {
            font-size: 0.7rem;
            background: #f1f5f9;
            color: #64748b;
            padding: 0.1rem 0.45rem;
            border-radius: 9999px;
            font-weight: 600;
        }
        .main-area {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }
        .topbar-title {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .user-meta {
            font-size: 0.875rem;
            color: var(--muted);
        }
        .role-badge {
            display: inline-block;
            background: var(--primary-soft);
            color: var(--primary-dark);
            padding: 0.15rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .menu-toggle, .sidebar-close {
            display: none;
            background: #f1f5f9;
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 0.4rem;
            padding: 0.35rem 0.6rem;
            font-size: 1rem;
            cursor: pointer;
        }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            z-index: 30;
        }
        .content {
            padding: 1.5rem;
            max-width: 1120px;
            width: 100%;
            margin: 0 auto;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0.65rem;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.25rem;
        }
        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        h1 { font-size: 1.35rem; margin: 0; }
        h2 { font-size: 1.05rem; margin: 0 0 0.75rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { text-align: left; padding: 0.65rem 0.75rem; border-bottom: 1px solid var(--border); }
        th { background: #f1f5f9; font-weight: 600; }
        .btn {
            display: inline-block;
            padding: 0.45rem 0.85rem;
            border-radius: 0.4rem;
            border: 0;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary { background: #e2e8f0; color: var(--text); }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: var(--danger-dark); }
        .btn-sm { padding: 0.3rem 0.65rem; font-size: 0.8rem; }
        .alert { padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; font-size: 0.9rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.3rem; }
        input[type="text"], input[type="number"], input[type="file"], select, textarea {
            width: 100%;
            max-width: 460px;
            padding: 0.5rem 0.65rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.4rem;
            font-size: 0.9rem;
            font-family: inherit;
        }
        .inline-form { display: inline; }
        .color-dot { display: inline-block; width: 14px; height: 14px; border-radius: 9999px; vertical-align: middle; margin-right: 0.35rem; border: 1px solid rgba(0,0,0,0.15); }
        .pagination { margin-top: 1rem; }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                transform: translateX(-100%);
            }
            .sidebar.is-open {
                transform: translateX(0);
            }
            .sidebar-backdrop.is-open {
                display: block;
            }
            .menu-toggle, .sidebar-close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .topbar {
                padding: 0.75rem 1rem;
            }
            .content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <div id="sidebar-backdrop" class="sidebar-backdrop" onclick="toggleSidebar(false)"></div>

        <aside id="app-sidebar" class="sidebar" aria-label="Menu Navigasi">
            <div class="sidebar-brand">
                <div>
                    <p class="brand-title">LaporFas</p>
                    <p class="brand-sub">Desa Panggung</p>
                </div>
                <button type="button" class="sidebar-close" onclick="toggleSidebar(false)" aria-label="Tutup Menu">&times;</button>
            </div>

            <nav class="sidebar-nav">
                @foreach ($menuItems as $item)
                    @if (!empty($item['route']))
                        @php
                            $isActive = request()->routeIs($item['active'] ?? $item['route']);
                        @endphp
                        <a href="{{ route($item['route']) }}" class="nav-link {{ $isActive ? 'is-active' : '' }}">
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @else
                        <span class="nav-link is-disabled" aria-disabled="true">
                            <span>{{ $item['label'] }}</span>
                            <span class="nav-soon">Segera</span>
                        </span>
                    @endif
                @endforeach
            </nav>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="menu-toggle" onclick="toggleSidebar(true)" aria-label="Buka Menu">&#9776;</button>
                    <h1 class="topbar-title">@yield('title', $title ?? 'Dashboard')</h1>
                </div>

                <div class="topbar-right">
                    @if ($currentUser)
                        <span class="user-meta">
                            <strong>{{ $currentUser->name }}</strong>
                            <span class="role-badge">{{ $currentUser->role }}</span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    @endif
                </div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin: 0; padding-left: 1.2rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
        }
    </script>
    @stack('scripts')
</body>
</html>
