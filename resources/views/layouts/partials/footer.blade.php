@php
    $waNumber = preg_replace('/\D+/', '', $infoToko->no_whatsapp ?? '6281234567890');
    $waText = rawurlencode('Halo Dapur Ayam Geprek, saya ingin berkonsultasi mengenai pemesanan katering.');
    $pelangganAktif = Auth::guard('pelanggan')->check();
@endphp

<footer class="site-footer text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <h2 class="h5 fw-bold text-white mb-3 d-flex align-items-center gap-2">
                    <span class="footer-brand-mark" aria-hidden="true"><i class="bi bi-fire"></i></span>
                    Dapur Ayam Geprek
                </h2>
                <p class="text-white-50 small mb-3 footer-copy">
                    Katering paket kotak dan hidangan untuk rapat, syukuran, serta acara keluarga.
                </p>
                @if ($infoToko?->status_halal)
                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2">
                        <i class="bi bi-patch-check-fill me-1" aria-hidden="true"></i>
                        {{ $infoToko->status_halal }}
                    </span>
                @endif
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="h6 fw-bold text-white mb-3">Tautan</h2>
                <ul class="list-unstyled small d-flex flex-column gap-2 footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('menu.katalog') }}">Katalog Menu</a></li>
                    <li><a href="{{ route('keranjang.index') }}">Keranjang Belanja</a></li>
                    @if ($pelangganAktif)
                        <li><a href="{{ route('pelanggan.pesanan.index') }}">Riwayat Pesanan</a></li>
                    @endif
                    @if (Auth::guard('admin')->check())
                        <li><a href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                    @endif
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h2 class="h6 fw-bold text-white mb-3">Jam Operasional & Kontak</h2>
                <p class="text-white-50 small mb-2">
                    <i class="bi bi-clock text-warning me-2" aria-hidden="true"></i>
                    {{ $infoToko->jam_buka ?? 'Jam operasional belum diatur.' }}
                </p>
                @if ($infoToko?->no_whatsapp)
                    <p class="text-white-50 small mb-3">
                        <i class="bi bi-whatsapp text-success me-2" aria-hidden="true"></i>{{ $infoToko->no_whatsapp }}
                    </p>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm px-3">
                        <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Konsultasi pesanan
                    </a>
                @endif
            </div>
        </div>

        <hr class="border-secondary my-4">
        <div class="text-center text-white-50 small">
            &copy; {{ date('Y') }} Dapur Ayam Geprek. Hak cipta dilindungi.
        </div>
    </div>
</footer>
