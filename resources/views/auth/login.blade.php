<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LaporFas Desa Panggung</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f3f4f6; margin: 0; display: grid; place-items: center; min-height: 100vh; color: #111827; }
        .card { background: #fff; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); width: 100%; max-width: 380px; }
        h1 { font-size: 1.25rem; margin: 0 0 0.25rem; }
        p.sub { color: #6b7280; font-size: 0.875rem; margin: 0 0 1.5rem; }
        label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.375rem; }
        input[type="email"], input[type="password"] { width: 100%; box-sizing: border-box; padding: 0.625rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; margin-bottom: 1rem; font-size: 0.95rem; }
        .remember { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; margin-bottom: 1.25rem; }
        button { width: 100%; padding: 0.7rem; background: #0f766e; color: #fff; border: 0; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; cursor: pointer; }
        button:hover { background: #115e59; }
        .error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 0.625rem 0.75rem; border-radius: 0.5rem; font-size: 0.875rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1>LaporFas Desa Panggung</h1>
        <p class="sub">Silakan masuk untuk melanjutkan.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label class="remember">
                <input type="checkbox" name="remember">
                Ingat saya
            </label>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>
