<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - LaporFas Desa Panggung</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; margin: 0; padding: 2rem; color: #0f172a; }
        .container { max-width: 640px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem 2rem; }
        h1 { margin: 0 0 0.75rem; font-size: 1.5rem; }
        p { margin: 0 0 1.25rem; color: #475569; }
        .badge { display: inline-block; background: #ccfbf1; color: #0f766e; padding: 0.2rem 0.6rem; border-radius: 9999px; font-weight: 600; font-size: 0.875rem; }
        button { padding: 0.55rem 1rem; background: #dc2626; color: #fff; border: 0; border-radius: 0.5rem; font-weight: 600; cursor: pointer; }
        button:hover { background: #b91c1c; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $title }}</h1>
        <p>
            Masuk sebagai <strong>{{ $user->name }}</strong>
            — Role aktif: <span class="badge">{{ $user->role }}</span>
        </p>

        @if ($user->role === 'admin')
            <p style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <a href="{{ route('admin.jenis-fasilitas.index') }}" style="color: #0f766e; font-weight: 600;">Kelola Jenis Fasilitas</a>
                <a href="{{ route('admin.fasilitas.index') }}" style="color: #0f766e; font-weight: 600;">Kelola Master Fasilitas</a>
            </p>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</body>
</html>
