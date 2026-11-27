<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Dapur Ayam Geprek</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at 8% 12%, rgba(244,119,33,.12), transparent 25%), #f7f5f2;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .container { min-height: 100vh; display: flex; align-items: center; }
        .auth-card {
            border: none;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 1.5rem 4rem rgba(51, 30, 21, .14);
        }
        .brand-panel {
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at 90% 15%, rgba(255,194,111,.3), transparent 35%), linear-gradient(145deg, #481414, #a32220 62%, #e35b2d);
            color: #fff;
        }
        .brand-panel::after { content: ''; position: absolute; width: 240px; height: 240px; right: -120px; bottom: -130px; border: 1px solid rgba(255,255,255,.2); border-radius: 50%; box-shadow: 0 0 0 30px rgba(255,255,255,.04), 0 0 0 60px rgba(255,255,255,.03); }
        .brand-panel > * { position: relative; z-index: 1; }
        .btn-geprek {
            background-color: #c62828;
            border-color: #c62828;
            color: #fff;
            font-weight: 600;
            border-radius: .75rem;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .btn-geprek:hover {
            background-color: #b91c1c;
            border-color: #b91c1c;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 .6rem 1.2rem rgba(198,40,40,.2);
        }
        .form-control { min-height: 48px; border-radius: .75rem; border-color: #e4e6eb; }
        .form-control:focus { border-color: #e89783; box-shadow: 0 0 0 .22rem rgba(198,40,40,.12); }
        @media (max-width: 575.98px) { .container { padding: 2rem 1rem !important; } .brand-panel { min-height: 220px; } }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card auth-card">
                <div class="row g-0">
                    <!-- Panel Kiri: Identitas Dapur Ayam Geprek -->
                    <div class="col-md-5 brand-panel p-4 p-lg-5 d-flex flex-column justify-content-between">
                        <div>
                            <a href="{{ route('home') }}" class="text-white text-decoration-none d-inline-flex align-items-center mb-4">
                                <i class="bi bi-arrow-left me-2"></i> Beranda
                            </a>
                            <div class="display-4 mb-3">🍗</div>
                            <h3 class="fw-bold mb-2">Dapur Ayam Geprek</h3>
                            <p class="opacity-75 mb-0">Pesan makanan favorit dengan mudah dan cepat.</p>
                        </div>
                        <div class="mt-4 small opacity-75">
                            Dapur Ayam Geprek &copy; 2026
                        </div>
                    </div>

                    <!-- Panel Kanan: Form Login -->
                    <div class="col-md-7 bg-white p-4 p-lg-5">
                        <h4 class="fw-bold mb-1">Selamat Datang</h4>
                        <p class="text-muted mb-4">Silakan masuk menggunakan akun Anda.</p>

                        <!-- Notifikasi Flash Message -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="contoh@email.com" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-geprek w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                            </button>
                        </form>

                        <div class="text-center mt-4 small">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-danger fw-semibold text-decoration-none">Daftar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
