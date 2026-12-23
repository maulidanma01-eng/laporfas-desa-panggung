@php
    $currentUser = auth()->user();
    $role = $currentUser?->role ?? 'warga';

    $roleLabels = [
        'admin' => 'Administrator (All Access)',
        'kades' => 'Kepala Desa Panggung',
        'kadus' => 'Kepala Dusun',
        'rt' => 'Ketua Rukun Tetangga',
        'warga' => 'Warga Desa Panggung',
    ];

    $fasilitasCount = $role === 'admin' ? \App\Models\Fasilitas::count() : null;
    $pengaduanCount = match ($role) {
        'admin' => \App\Models\Pengaduan::count(),
        'kades' => \App\Models\Pengaduan::whereIn('status', ['terverifikasi', 'diproses'])->count(),
        'kadus' => $currentUser?->dusun_id
            ? \App\Models\Pengaduan::whereHas('rt', fn ($q) => $q->where('dusun_id', $currentUser->dusun_id))
                ->where('status', 'verifikasi_kadus')
                ->count()
            : 0,
        'rt' => $currentUser?->rt_id
            ? \App\Models\Pengaduan::where('rt_id', $currentUser->rt_id)
                ->whereIn('status', ['diterima', 'verifikasi_rt'])
                ->count()
            : 0,
        default => null,
    };

    $sectionsByRole = [
        'warga' => [
            'MENU UTAMA' => [
                ['label' => 'Beranda', 'route' => 'warga.dashboard', 'active' => 'warga.dashboard', 'icon' => 'home'],
            ],
            'PENGADUAN' => [
                ['label' => 'Buat Pengaduan', 'route' => 'warga.pengaduan.create', 'active' => 'warga.pengaduan.create', 'icon' => 'plus'],
                ['label' => 'Status Laporan Saya', 'route' => 'warga.pengaduan.index', 'active' => ['warga.pengaduan.index', 'warga.pengaduan.show'], 'icon' => 'list'],
                ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index', 'icon' => 'map'],
            ],
        ],
        'rt' => [
            'MENU UTAMA' => [
                ['label' => 'Dashboard', 'route' => 'rt.dashboard', 'active' => 'rt.dashboard', 'icon' => 'home'],
            ],
            'PENGADUAN' => [
                ['label' => 'Verifikasi Masuk', 'route' => 'rt.verifikasi.index', 'active' => 'rt.verifikasi.*', 'icon' => 'check', 'badge' => $pengaduanCount],
                ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index', 'icon' => 'map'],
            ],
            'WILAYAH & FASILITAS' => [
                ['label' => 'Data Fasilitas', 'route' => null, 'icon' => 'building'],
            ],
        ],
        'kadus' => [
            'MENU UTAMA' => [
                ['label' => 'Dashboard', 'route' => 'kadus.dashboard', 'active' => 'kadus.dashboard', 'icon' => 'home'],
            ],
            'PENGADUAN' => [
                ['label' => 'Verifikasi Masuk', 'route' => 'kadus.verifikasi.index', 'active' => 'kadus.verifikasi.*', 'icon' => 'check', 'badge' => $pengaduanCount],
                ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index', 'icon' => 'map'],
            ],
            'WILAYAH & FASILITAS' => [
                ['label' => 'Rekap RT', 'route' => null, 'icon' => 'users'],
            ],
        ],
        'kades' => [
            'MENU UTAMA' => [
                ['label' => 'Dashboard', 'route' => 'kades.dashboard', 'active' => 'kades.dashboard', 'icon' => 'home'],
            ],
            'PENGADUAN' => [
                ['label' => 'Persetujuan & Penanganan', 'route' => 'kades.penanganan.index', 'active' => ['kades.penanganan.index', 'kades.penanganan.show'], 'icon' => 'check', 'badge' => $pengaduanCount],
                ['label' => 'Monitoring Laporan', 'route' => 'kades.monitoring.index', 'active' => 'kades.monitoring.index', 'icon' => 'list'],
                ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index', 'icon' => 'map'],
            ],
            'MANAJEMEN' => [
                ['label' => 'Ekspor', 'route' => 'laporan.index', 'active' => 'laporan.*', 'icon' => 'download'],
            ],
        ],
        'admin' => [
            'MENU UTAMA' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
            ],
            'WILAYAH & FASILITAS' => [
                ['label' => 'Master Wilayah', 'route' => 'admin.wilayah.index', 'active' => 'admin.wilayah.*', 'icon' => 'map-pin'],
                ['label' => 'Master Fasilitas', 'route' => 'admin.fasilitas.index', 'active' => ['admin.fasilitas.*', 'admin.jenis-fasilitas.*'], 'icon' => 'building', 'badge' => $fasilitasCount],
            ],
            'PENGADUAN' => [
                ['label' => 'Semua Pengaduan', 'route' => 'admin.pengaduan.index', 'active' => 'admin.pengaduan.*', 'icon' => 'list', 'badge' => $pengaduanCount],
                ['label' => 'Peta Kerusakan', 'route' => 'peta.index', 'active' => 'peta.index', 'icon' => 'map'],
            ],
            'MANAJEMEN' => [
                ['label' => 'Kelola Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'users'],
                ['label' => 'Ekspor', 'route' => 'laporan.index', 'active' => 'laporan.*', 'icon' => 'download'],
            ],
        ],
    ];

    $navSections = $sectionsByRole[$role] ?? $sectionsByRole['warga'];
    $logoExists = file_exists(public_path('images/logo-desa-panggung.png'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $title ?? 'Dashboard') - LaporFas Desa Panggung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --bg-canvas: #F7F9F8;
            --surface: #FFFFFF;
            --border: #E3EAE6;
            --border-strong: #CBD8D1;
            --text: #111C16;
            --text-muted: #52635A;
            --sidebar-bg: #0F5132;
            --sidebar-footer: #0B3E26;
            --sidebar-hover: rgba(255, 255, 255, 0.09);
            --sidebar-text: #E6F4EC;
            --sidebar-muted: #9DC4B0;
            --primary: #065F46;
            --primary-bright: #10B981;
            --primary-hover: #047857;
            --primary-soft: #E6F7F0;
            --gold: #D97706;
            --gold-bright: #F59E0B;
            --gold-soft: #FEF3C7;
            --danger: #DC2626;
            --danger-dark: #B91C1C;
            --danger-soft: #FEE2E2;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg-canvas);
            color: var(--text);
            font-size: 0.875rem;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, .brand-title, button, input, select, textarea {
            font-family: inherit;
        }
        code, .tabular {
            font-variant-numeric: tabular-nums;
        }
        code {
            font-family: inherit;
            background: #EFF5F2;
            color: #065F46;
            padding: 0.16rem 0.45rem;
            border-radius: 0.3rem;
            font-size: inherit;
            font-weight: 600;
        }
        .app-shell {
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 264px;
            height: 100vh;
            height: 100dvh;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            transition: transform 0.22s ease;
            z-index: 40;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-brand {
            flex-shrink: 0;
            padding: 1.1rem 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }
        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 9999px;
            object-fit: cover;
            border: 2px solid var(--gold-bright);
            background: #FFFFFF;
            flex-shrink: 0;
        }
        .brand-logo-fallback {
            width: 42px;
            height: 42px;
            border-radius: 9999px;
            border: 2px solid var(--gold-bright);
            background: var(--primary);
            color: #FFFFFF;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .brand-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.25;
        }
        .brand-sub {
            font-size: 0.72rem;
            color: var(--sidebar-muted);
            margin: 0.1rem 0 0;
        }
        .sidebar-nav {
            padding: 0.85rem 0.75rem;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .nav-section-title {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--sidebar-muted);
            padding: 0 0.65rem;
            margin: 0 0 0.35rem;
            text-transform: uppercase;
        }
        .nav-group {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.58rem 0.75rem;
            border-radius: 0.55rem;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--sidebar-text);
            transition: background 0.15s ease, color 0.15s ease;
        }
        .nav-link-inner {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            min-width: 0;
        }
        .nav-icon {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.9;
        }
        .nav-link:hover:not(.is-disabled):not(.is-active) {
            background: var(--sidebar-hover);
            color: #FFFFFF;
        }
        .nav-link.is-active {
            background: var(--primary-bright);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.28);
        }
        .nav-link.is-disabled {
            color: rgba(230, 244, 236, 0.45);
            cursor: not-allowed;
        }
        .nav-badge {
            font-size: 0.72rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            padding: 0.1rem 0.45rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
        }
        .nav-link.is-active .nav-badge {
            background: rgba(255, 255, 255, 0.25);
        }
        .nav-soon {
            font-size: 0.68rem;
            background: rgba(255, 255, 255, 0.1);
            color: var(--sidebar-muted);
            padding: 0.1rem 0.45rem;
            border-radius: 9999px;
        }
        .sidebar-footer {
            flex-shrink: 0;
            background: var(--sidebar-footer);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.85rem 0.9rem;
        }
        .user-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.6rem;
            padding: 0.75rem;
        }
        .user-card-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #FFFFFF;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-card-role {
            font-size: 0.74rem;
            color: var(--sidebar-muted);
            margin: 0.1rem 0 0.65rem;
        }
        .btn-logout {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.42rem 0.75rem;
            border-radius: 0.45rem;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.06);
            color: #FFFFFF;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .btn-logout:hover {
            background: rgba(220, 38, 38, 0.85);
            border-color: rgba(220, 38, 38, 0.9);
        }
        .sidebar-version {
            margin-top: 0.6rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.7rem;
            color: var(--sidebar-muted);
        }
        /* Main Area & Topbar */
        .main-area {
            padding-left: 264px;
            min-height: 100vh;
            width: 100%;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.85rem 1.75rem;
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
            gap: 0.85rem;
            min-width: 0;
        }
        .topbar-title {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.25;
        }
        .topbar-breadcrumb {
            margin: 0.1rem 0 0;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: var(--text-muted);
            text-transform: uppercase;
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .menu-toggle, .sidebar-close {
            display: none;
            background: var(--bg-canvas);
            border: 1px solid var(--border-strong);
            color: var(--text);
            border-radius: 0.45rem;
            padding: 0.35rem 0.6rem;
            font-size: 1.05rem;
            cursor: pointer;
        }
        .sidebar-close {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
        }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 81, 50, 0.45);
            z-index: 30;
        }
        .content {
            padding: 1.35rem 1.75rem 2rem;
            max-width: 1240px;
            width: 100%;
            margin: 0 auto;
        }
        /* Summary Pills */
        .summary-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-bottom: 1.15rem;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 9999px;
            padding: 0.38rem 0.85rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text);
            font-variant-numeric: tabular-nums;
            box-shadow: 0 1px 2px rgba(17, 28, 22, 0.03);
        }
        .pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: var(--primary-bright);
        }
        .pill-dot.gold { background: var(--gold-bright); }
        .pill-dot.danger { background: var(--danger); }
        .pill-dot.emerald { background: var(--primary); }
        /* Toolbar */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.15rem;
        }
        .toolbar-filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            flex: 1;
        }
        .toolbar-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        /* Cards & Tables */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            padding: 1.25rem 1.4rem;
            margin-bottom: 1.2rem;
            box-shadow: 0 1px 3px rgba(17, 28, 22, 0.03);
        }
        .card-flush {
            padding: 0;
            overflow: hidden;
        }
        .card-header {
            padding: 1rem 1.35rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .card-header h1, .card-header h2 {
            margin: 0;
            font-size: 1.02rem;
        }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        h1 { font-size: 1.25rem; margin: 0; }
        h2 { font-size: 1.02rem; margin: 0 0 0.75rem; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }
        th, td {
            text-align: left;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        th {
            background: #F9FBFA;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
        }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #FAFDFB; }
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.5rem 0.95rem;
            border-radius: 0.5rem;
            border: 1px solid transparent;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn-primary { background: var(--primary); color: #FFFFFF; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-forest { background: var(--sidebar-bg); color: #FFFFFF; border-color: var(--gold-bright); }
        .btn-forest:hover { background: var(--primary); }
        .btn-secondary { background: var(--surface); color: var(--text); border-color: var(--border-strong); }
        .btn-secondary:hover { background: #F1F6F3; }
        .btn-danger { background: var(--danger); color: #FFFFFF; }
        .btn-danger:hover { background: var(--danger-dark); }
        .btn-sm { padding: 0.34rem 0.7rem; font-size: 0.79rem; }
        /* Badges */
        .role-badge, .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.62rem;
            border-radius: 9999px;
            font-size: 0.76rem;
            font-weight: 600;
            background: var(--primary-soft);
            color: var(--primary);
            white-space: nowrap;
        }
        .badge-diterima, .badge-verifikasi_rt, .badge-verifikasi_kadus, .badge-sedang {
            background: var(--gold-soft);
            color: #92400E;
        }
        .badge-terverifikasi, .badge-diproses {
            background: #E0F2FE;
            color: #075985;
        }
        .badge-selesai, .badge-ringan, .badge-active {
            background: var(--primary-soft);
            color: var(--primary);
        }
        .badge-ditolak, .badge-berat {
            background: var(--danger-soft);
            color: #991B1B;
        }
        /* Alerts & Forms */
        .alert {
            padding: 0.8rem 1rem;
            border-radius: 0.55rem;
            margin-bottom: 1rem;
            font-size: 0.88rem;
            font-weight: 500;
        }
        .alert-success { background: var(--primary-soft); color: #065F46; border: 1px solid #A7F3D0; }
        .alert-error { background: var(--danger-soft); color: #991B1B; border: 1px solid #FECACA; }
        .form-group { margin-bottom: 1rem; }
        label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: var(--text);
        }
        input[type="text"], input[type="number"], input[type="email"], input[type="password"], input[type="date"], input[type="file"], select, textarea {
            width: 100%;
            max-width: 480px;
            padding: 0.52rem 0.72rem;
            border: 1px solid var(--border-strong);
            border-radius: 0.48rem;
            font-size: 0.88rem;
            font-family: inherit;
            background: var(--surface);
            color: var(--text);
        }
        input:focus, select:focus, textarea:focus {
            outline: 2px solid rgba(16, 185, 129, 0.25);
            border-color: var(--primary-bright);
        }
        .toolbar-filters input, .toolbar-filters select {
            width: auto;
            min-width: 165px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }
        .form-span-full {
            grid-column: 1 / -1;
        }
        .form-grid-2 .form-group,
        .form-grid-3 .form-group {
            margin-bottom: 0;
        }
        .form-grid-2 input,
        .form-grid-2 select,
        .form-grid-2 textarea,
        .form-grid-3 input,
        .form-grid-3 select,
        .form-grid-3 textarea {
            max-width: 100%;
        }
        .form-actions {
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }
        @media (max-width: 768px) {
            .form-grid-2,
            .form-grid-3 {
                grid-template-columns: 1fr;
            }
        }
        .inline-form { display: inline; }
        .color-dot {
            display: inline-block;
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            vertical-align: middle;
            margin-right: 0.35rem;
            border: 1px solid rgba(0, 0, 0, 0.15);
        }
        /* Pagination */
        .pagination {
            padding: 0.85rem 1.25rem;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
        }
        .pagination nav { display: flex; gap: 0.35rem; align-items: center; flex-wrap: wrap; }
        .pagination a, .pagination span {
            padding: 0.32rem 0.65rem;
            border-radius: 0.4rem;
            border: 1px solid var(--border);
            font-size: 0.8rem;
            text-decoration: none;
            color: var(--text);
            background: var(--surface);
        }
        .pagination span[aria-current="page"] span {
            background: var(--primary);
            color: #FFFFFF;
            border-color: var(--primary);
        }

        @media (max-width: 860px) {
            .main-area { padding-left: 0; }
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.is-open { transform: translateX(0); }
            .sidebar-backdrop.is-open { display: block; }
            .menu-toggle, .sidebar-close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .topbar { padding: 0.75rem 1rem; }
            .content { padding: 1rem; }
        }

        @media print {
            .sidebar, .topbar, .sidebar-backdrop, .no-print { display: none !important; }
            .main-area { padding-left: 0 !important; }
            .content { padding: 0; max-width: 100%; }
            .card { border: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <div id="sidebar-backdrop" class="sidebar-backdrop" onclick="toggleSidebar(false)"></div>

        <aside id="app-sidebar" class="sidebar" aria-label="Menu Navigasi">
            <div class="sidebar-brand">
                <div class="brand-wrap">
                    @if ($logoExists)
                        <img src="{{ asset('images/logo-desa-panggung.png') }}" alt="Logo Pemerintah Desa Panggung" class="brand-logo">
                    @else
                        <div class="brand-logo-fallback">DP</div>
                    @endif
                    <div>
                        <p class="brand-title">LaporFas<br>Desa Panggung</p>
                        <p class="brand-sub">Sistem Pengaduan Fasilitas</p>
                    </div>
                </div>
                <button type="button" class="sidebar-close" onclick="toggleSidebar(false)" aria-label="Tutup Menu">&times;</button>
            </div>

            <nav class="sidebar-nav">
                @foreach ($navSections as $sectionTitle => $items)
                    <div>
                        <p class="nav-section-title">{{ $sectionTitle }}</p>
                        <div class="nav-group">
                            @foreach ($items as $item)
                                @if (!empty($item['route']))
                                    @php
                                        $isActive = request()->routeIs($item['active'] ?? $item['route']);
                                    @endphp
                                    <a href="{{ route($item['route']) }}" class="nav-link {{ $isActive ? 'is-active' : '' }}">
                                        <span class="nav-link-inner">
                                            @include('partials.nav_icon', ['icon' => $item['icon'] ?? 'dot'])
                                            <span>{{ $item['label'] }}</span>
                                        </span>
                                        @if (isset($item['badge']) && $item['badge'] !== null)
                                            <span class="nav-badge">{{ $item['badge'] }}</span>
                                        @endif
                                    </a>
                                @else
                                    <span class="nav-link is-disabled" aria-disabled="true">
                                        <span class="nav-link-inner">
                                            @include('partials.nav_icon', ['icon' => $item['icon'] ?? 'dot'])
                                            <span>{{ $item['label'] }}</span>
                                        </span>
                                        <span class="nav-soon">Segera</span>
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            @if ($currentUser)
                <div class="sidebar-footer">
                    <div class="user-card">
                        <p class="user-card-name">{{ $currentUser->name }}</p>
                        <p class="user-card-role">{{ $roleLabels[$role] ?? strtoupper($role) }}</p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    </div>
                    <div class="sidebar-version">
                        <span>LaporFas v1.0</span>
                        <span>{{ strtoupper($role) }}</span>
                    </div>
                </div>
            @endif
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="menu-toggle" onclick="toggleSidebar(true)" aria-label="Buka Menu">&#9776;</button>
                    <div>
                        <h1 class="topbar-title">@yield('title', $title ?? 'Dashboard')</h1>
                        <p class="topbar-breadcrumb">
                            @yield('breadcrumb', strtoupper($role) . ' / DESA PANGGUNG')
                        </p>
                    </div>
                </div>

                <div class="topbar-actions">
                    @yield('header_actions')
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
