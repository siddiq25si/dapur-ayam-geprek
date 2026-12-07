@php
    $keranjang = session('keranjang', []);
    $totalItem = array_sum(array_column($keranjang, 'jumlah'));
    $pelangganAktif = Auth::guard('pelanggan')->check()
        ? Auth::guard('pelanggan')->user()
        : null;
    $adminAktif = Auth::guard('admin')->check()
        ? Auth::guard('admin')->user()
        : null;
@endphp

<header class="public-topbar">
    <div class="container d-flex justify-content-between align-items-center gap-3">
        <span><i class="bi bi-egg-fried me-2" aria-hidden="true"></i>Paket katering untuk rapat, syukuran, dan acara keluarga.</span>
        <a href="{{ route('menu.katalog') }}">Jelajahi menu <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i></a>
    </div>
</header>

<nav class="navbar navbar-expand-lg sticky-top py-3 public-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="brand-mark rounded-3 d-inline-flex align-items-center justify-content-center" aria-hidden="true">
                <i class="bi bi-fire"></i>
            </span>
            <span class="brand-name">Dapur Ayam Geprek</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublik" aria-controls="navbarPublik" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPublik">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold gap-lg-2 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#menu-unggulan">
                        Menu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#tentang-dapur">
                        Tentang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#galeri-katering">
                        Galeri
                    </a>
                </li>
                @if ($pelangganAktif)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.pesanan.*') ? 'active' : '' }}" href="{{ route('pelanggan.pesanan.index') }}" @if (request()->routeIs('pelanggan.pesanan.*')) aria-current="page" @endif>
                            Pesanan Saya
                        </a>
                    </li>
                @endif
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 pb-2 pb-lg-0">
                <a href="{{ route('keranjang.index') }}" class="btn btn-cart position-relative">
                    <i class="bi bi-cart3" aria-hidden="true"></i>
                    <span class="ms-1">Keranjang</span>
                    <span class="cart-count" aria-label="{{ $totalItem }} item di keranjang">{{ $totalItem }}</span>
                </a>

                @if ($pelangganAktif)
                    <div class="dropdown">
                        <button class="btn btn-user dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span>
                            <span class="text-start">
                                <small class="d-block text-muted">Akun pelanggan</small>
                                <strong>{{ $pelangganAktif->nama }}</strong>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 p-2">
                            <li><div class="dropdown-header px-2">{{ $pelangganAktif->nama }}</div></li>
                            <li>
                                <a class="dropdown-item rounded-2" href="{{ route('pelanggan.pesanan.index') }}">
                                    <i class="bi bi-bag-check me-2 text-danger" aria-hidden="true"></i> Riwayat Pesanan
                                </a>
                            </li>
                            @if ($adminAktif)
                                <li>
                                    <a class="dropdown-item rounded-2" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2 text-danger" aria-hidden="true"></i> Panel Admin
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i> Keluar dari akun pelanggan
                                    </button>
                                </form>
                            </li>
                            @if ($adminAktif)
                                <li>
                                    <form action="{{ route('admin.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-2 text-danger">
                                            <i class="bi bi-shield-lock me-2" aria-hidden="true"></i> Keluar dari panel admin
                                        </button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>
                @elseif ($adminAktif)
                    <div class="dropdown">
                        <button class="btn btn-user dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span>
                            <span class="text-start">
                                <small class="d-block text-muted">Admin</small>
                                <strong>{{ $adminAktif->nama }}</strong>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 p-2">
                            <li>
                                <a class="dropdown-item rounded-2" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-danger" aria-hidden="true"></i> Panel Admin
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i> Keluar dari panel admin
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endif

                @if (!$pelangganAktif)
                    <a href="{{ route('login') }}" class="btn btn-outline-dark px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-gold px-3 fw-semibold">Daftar</a>
                @endif
            </div>
        </div>
    </div>
</nav>
