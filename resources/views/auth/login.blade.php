@php
    $logoExists = file_exists(public_path('images/logo-desa-panggung.png'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LaporFas Desa Panggung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(145deg, #F7F9F8 0%, #E6F4EC 100%);
            margin: 0;
            display: grid;
            place-items: center;
            min-height: 100vh;
            padding: 1.25rem;
            color: #111C16;
        }
        .login-card {
            background: #FFFFFF;
            border: 1px solid #E3EAE6;
            border-top: 4px solid #0F5132;
            border-radius: 0.9rem;
            box-shadow: 0 12px 30px rgba(15, 81, 50, 0.08);
            width: 100%;
            max-width: 410px;
            padding: 2rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1.5rem;
        }
        .brand-logo {
            width: 52px;
            height: 52px;
            border-radius: 9999px;
            object-fit: cover;
            border: 2px solid #F59E0B;
            background: #FFFFFF;
            flex-shrink: 0;
        }
        .brand-fallback {
            width: 52px;
            height: 52px;
            border-radius: 9999px;
            border: 2px solid #F59E0B;
            background: #0F5132;
            color: #FFFFFF;
            display: grid;
            place-items: center;
            font-weight: 700;
        }
        h1 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.2rem;
            margin: 0;
            color: #0F5132;
        }
        .sub {
            color: #52635A;
            font-size: 0.82rem;
            margin: 0.15rem 0 0;
        }
        label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: #111C16;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 0.62rem 0.78rem;
            border: 1px solid #CBD8D1;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.92rem;
            font-family: inherit;
        }
        input:focus {
            outline: 2px solid rgba(16, 185, 129, 0.25);
            border-color: #10B981;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 500;
            color: #52635A;
            margin-bottom: 1.25rem;
        }
        button {
            width: 100%;
            padding: 0.72rem;
            background: #065F46;
            color: #FFFFFF;
            border: 0;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        button:hover { background: #047857; }
        .error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
            padding: 0.68rem 0.8rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .footer-note {
            margin: 1.25rem 0 0;
            text-align: center;
            font-size: 0.75rem;
            color: #52635A;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            @if ($logoExists)
                <img src="{{ asset('images/logo-desa-panggung.png') }}" alt="Logo Pemerintah Desa Panggung" class="brand-logo">
            @else
                <div class="brand-fallback">DP</div>
            @endif
            <div>
                <h1>LaporFas Desa Panggung</h1>
                <p class="sub">Sistem Pengaduan Fasilitas</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@desapanggung.test" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Masukkan password" required>

            <label class="remember">
                <input type="checkbox" name="remember">
                Ingat saya di perangkat ini
            </label>

            <button type="submit">Masuk ke Sistem</button>
        </form>

        <p class="footer-note">Pemerintah Desa Panggung &bull; Kabupaten Tanah Laut</p>
    </div>
</body>
</html>
