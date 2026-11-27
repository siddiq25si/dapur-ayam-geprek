@php
    $keranjang = session('keranjang', []);
    $totalItem = array_sum(array_column($keranjang, 'jumlah'));
@endphp

<nav class="navbar navbar-expand-lg navbar-light sticky-top py-3 public-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-danger" href="{{ route('home') }}">
            <span class="brand-mark rounded-3 d-inline-flex align-items-center justify-content-center">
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
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('menu.katalog') ? 'active' : '' }}" href="{{ route('menu.katalog') }}">
                        Katalog Menu
                    </a>
                </li>
                @auth
                    @if (Auth::user()->role === 'pelanggan')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.pesanan.*') ? 'active' : '' }}" href="{{ route('pelanggan.pesanan.index') }}">
                                Pesanan Saya
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 pb-2 pb-lg-0">
                <a href="{{ route('keranjang.index') }}" class="btn btn-cart position-relative">
                    <i class="bi bi-cart3"></i>
                    <span class="d-none d-sm-inline ms-1">Keranjang</span>
                    <span class="cart-count">{{ $totalItem }}</span>
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-dark px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-danger px-3 fw-semibold">Daftar</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-user dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar"><i class="bi bi-person-fill"></i></span>
                            <span class="text-start"><small class="d-block text-muted">Halo, {{ Auth::user()->role === 'admin' ? 'Admin' : 'Pelanggan' }}</small><strong>{{ Auth::user()->nama }}</strong></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2">
                            <li><div class="dropdown-header px-2">{{ Auth::user()->nama }}</div></li>
                            @if (Auth::user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item rounded-2" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2 text-danger"></i> Dashboard Admin
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a class="dropdown-item rounded-2" href="{{ route('pelanggan.pesanan.index') }}">
                                        <i class="bi bi-bag-check me-2 text-danger"></i> Riwayat Pesanan
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>
