@php
    $keranjang = session('keranjang', []);
    $totalItem = array_sum(array_column($keranjang, 'jumlah'));
@endphp

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-danger" href="{{ route('home') }}">
            <span class="bg-danger text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="bi bi-fire"></i>
            </span>
            <span>Dapur Ayam Geprek</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublik">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPublik">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active text-danger' : '' }}" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('menu.katalog') ? 'active text-danger' : '' }}" href="{{ route('menu.katalog') }}">
                        Katalog Menu
                    </a>
                </li>
                @auth
                    @if (Auth::user()->role === 'pelanggan')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.pesanan.*') ? 'active text-danger' : '' }}" href="{{ route('pelanggan.pesanan.index') }}">
                                Pesanan Saya
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                <!-- Ikon Keranjang Belanja -->
                <a href="{{ route('keranjang.index') }}" class="btn btn-outline-danger position-relative me-1">
                    <i class="bi bi-cart3"></i>
                    <span class="d-none d-sm-inline ms-1">Keranjang</span>
                    @if ($totalItem > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $totalItem }}
                        </span>
                    @endif
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-dark px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-danger px-3">Daftar</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-dark dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ Auth::user()->nama }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            @if (Auth::user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2 text-danger"></i> Dashboard Admin
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a class="dropdown-item" href="{{ route('pelanggan.pesanan.index') }}">
                                        <i class="bi bi-bag-check me-2 text-danger"></i> Riwayat Pesanan
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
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
