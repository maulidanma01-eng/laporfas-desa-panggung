<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - LaporFas Desa Panggung</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; margin: 0; color: #0f172a; }
        header { background: #0f766e; color: #fff; padding: 0.9rem 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        header nav { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
        header a { color: #e2e8f0; text-decoration: none; font-weight: 500; font-size: 0.95rem; }
        header a:hover, header a.active { color: #fff; text-decoration: underline; }
        main { max-width: 1080px; margin: 1.5rem auto; padding: 0 1rem; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 0.65rem; padding: 1.25rem 1.5rem; margin-bottom: 1.25rem; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem; }
        h1 { font-size: 1.35rem; margin: 0; }
        h2 { font-size: 1.05rem; margin: 0 0 0.75rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { text-align: left; padding: 0.65rem 0.75rem; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; font-weight: 600; }
        .btn { display: inline-block; padding: 0.45rem 0.85rem; border-radius: 0.4rem; border: 0; font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #0f766e; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-sm { padding: 0.3rem 0.6rem; font-size: 0.8rem; }
        .alert { padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; font-size: 0.9rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.3rem; }
        input[type="text"], input[type="number"], input[type="file"], select { width: 100%; max-width: 460px; box-sizing: border-box; padding: 0.5rem 0.65rem; border: 1px solid #cbd5e1; border-radius: 0.4rem; font-size: 0.9rem; }
        .inline-form { display: inline; }
        .color-dot { display: inline-block; width: 14px; height: 14px; border-radius: 9999px; vertical-align: middle; margin-right: 0.35rem; border: 1px solid rgba(0,0,0,0.15); }
        .pagination { margin-top: 1rem; }
    </style>
</head>
<body>
    <header>
        <strong>LaporFas Desa Panggung — Admin</strong>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.jenis-fasilitas.index') }}">Jenis Fasilitas</a>
            <a href="{{ route('admin.fasilitas.index') }}">Master Fasilitas</a>
            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </nav>
    </header>

    <main>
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
</body>
</html>
