<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk {{ $isAdminLogin ? 'Admin' : 'Pelanggan' }} - Dapur Ayam Geprek</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --brand-red: #141311; --brand-deep: #080807; --gold: #C59B4E; --ink: #141311; --cream: #FAF8F5; }
        body { min-height: 100vh; display: flex; flex-direction: column; background: var(--cream); color: var(--ink); font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
        .btn, .navbar-brand { font-family: 'Plus Jakarta Sans', sans-serif; }
        .auth-header, .auth-footer { flex: 0 0 auto; }
        .auth-header { padding: 1.25rem 0; }
        .auth-main { flex: 1 0 auto; display: grid; place-items: center; padding-top: 1rem; padding-bottom: 3rem; }
        .auth-card { width: min(100%, 980px); overflow: hidden; border: 1px solid #E5DED3; border-radius: 1.25rem; background: #fff; }
        .brand-panel { position: relative; min-height: 510px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; padding: 2rem; background: var(--brand-red); color: #fff; }
        .brand-panel::after { position: absolute; right: -5rem; bottom: -7rem; width: 18rem; height: 18rem; border: 1px solid rgba(255,255,255,.2); border-radius: 50%; content: ''; pointer-events: none; }
        .brand-panel > * { position: relative; z-index: 1; }
        .brand-panel .text-white-75 { color: rgba(255,255,255,.84) !important; }
        .brand-food-mark { display: grid; width: 5rem; height: 5rem; place-items: center; margin: 2.5rem 0 1.4rem; border: 1px solid rgba(197,155,78,.55); border-radius: 1.1rem; color: #E1BF7B; font-size: 2.7rem; }
        .auth-form-panel { padding: clamp(1.5rem, 5vw, 3.5rem); }
        .auth-form-panel .form-control { min-height: 48px; border-color: #E5DED3; border-radius: .75rem; }
        .auth-form-panel .form-control:focus { border-color: #A98235; box-shadow: 0 0 0 .22rem rgba(197,155,78,.2); }
        .btn-geprek { min-height: 48px; border-color: var(--gold); border-radius: 999px; background: var(--gold); color: var(--ink); font-weight: 700; }
        .btn-geprek:hover { border-color: #D6B66F; background: #D6B66F; color: var(--ink); }
        .text-danger { color: #76591F !important; }
        a[href], button, label[for] { cursor: pointer; }
        button:disabled { cursor: not-allowed; }
        a:focus-visible, button:focus-visible, input:focus-visible { outline: 3px solid #A98235; outline-offset: 3px; }
        @media (max-width: 767.98px) { .auth-main { padding-top: 0; } .brand-panel { min-height: 260px; } .brand-food-mark { width: 3.5rem; height: 3.5rem; margin: 1.25rem 0 .8rem; font-size: 1.8rem; } }
        @media (max-width: 420px) { .auth-header nav { align-items: flex-start !important; flex-direction: column; gap: .75rem; } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; } }
    </style>
</head>
<body>
<header class="auth-header">
    <nav class="container d-flex justify-content-between align-items-center" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="navbar-brand fw-bold text-decoration-none text-danger">Dapur Ayam Geprek</a>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali ke beranda</a>
    </nav>
</header>

<main class="auth-main container">
    <div class="auth-card">
        <div class="row g-0">
            <section class="col-md-5 brand-panel">
                <div>
                    <span class="brand-food-mark" aria-hidden="true"><i class="bi bi-egg-fried"></i></span>
                    <h1 class="h3 fw-bold mb-2">{{ $isAdminLogin ? 'Kelola dapur kami' : 'Pesan dari dapur kami' }}</h1>
                    <p class="mb-0 text-white-75">
                        {{ $isAdminLogin ? 'Masuk untuk mengelola menu dan pesanan.' : 'Masuk untuk mengatur pesanan katering dan melihat perkembangannya.' }}
                    </p>
                </div>
                <span class="small text-white-75">Dapur Ayam Geprek</span>
            </section>

            <section class="col-md-7 auth-form-panel">
                <h2 class="h2 fw-bold mb-1">Masuk ke {{ $isAdminLogin ? 'panel admin' : 'akun pelanggan' }}</h2>
                <p class="text-secondary mb-4">Gunakan email dan kata sandi yang terdaftar.</p>

                <form action="{{ $isAdminLogin ? route('admin.login.post') : route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Kata sandi</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-geprek w-100">
                        <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Masuk
                    </button>
                </form>

                @if ($isAdminLogin)
                    <p class="text-center mt-4 mb-0 small">
                        Login pelanggan?
                        <a href="{{ route('login') }}" class="text-danger fw-semibold">Masuk di sini</a>
                    </p>
                @else
                    <p class="text-center mt-4 mb-0 small">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-danger fw-semibold">Daftar sebagai pelanggan</a>
                    </p>
                @endif
            </section>
        </div>
    </div>
</main>

<footer class="auth-footer py-3 text-center small text-secondary">Dapur Ayam Geprek</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@include('layouts.partials.ui-scripts')
</body>
</html>
