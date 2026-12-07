@php
    $waNumber = preg_replace('/\D+/', '', $infoToko->no_whatsapp ?? '6281234567890');
    $waText = rawurlencode('Halo Dapur Ayam Geprek, saya ingin berkonsultasi mengenai pemesanan katering.');
    $pelangganAktif = Auth::guard('pelanggan')->check();
@endphp

<footer class="site-footer text-light pt-5 pb-4">
    <div class="container">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 align-items-start">
            <div class="col">
                <h2 class="footer-brand h5 text-white mb-3 d-flex align-items-center gap-2">
                    <span class="footer-brand-mark" aria-hidden="true"><i class="bi bi-fire"></i></span>
                    Dapur Ayam Geprek
                </h2>
                <p class="text-white-50 small mb-3 footer-copy">
                    Paket kotak dan hidangan ayam geprek untuk rapat, syukuran, serta acara keluarga.
                </p>
                @if ($infoToko?->status_halal)
                    <span class="badge footer-status px-3 py-2">
                        <i class="bi bi-patch-check-fill me-1" aria-hidden="true"></i>
                        {{ $infoToko->status_halal }}
                    </span>
                @endif
            </div>

            <div class="col">
                <h2 class="h6 text-white mb-3">Jelajahi</h2>
                <ul class="list-unstyled small d-flex flex-column gap-2 footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('menu.katalog') }}">Katalog Menu</a></li>
                    <li><a href="{{ route('keranjang.index') }}">Keranjang Belanja</a></li>
                    @if ($pelangganAktif)
                        <li><a href="{{ route('pelanggan.pesanan.index') }}">Riwayat Pesanan</a></li>
                    @endif
                    <li><a href="{{ route('home') }}#tentang-dapur">Tentang Dapur</a></li>
                </ul>
            </div>

            <div class="col">
                <h2 class="h6 text-white mb-3">Pemesanan</h2>
                <ul class="list-unstyled small d-flex flex-column gap-2 footer-links">
                    <li><a href="{{ route('menu.katalog') }}">Pilih menu katering</a></li>
                    <li><a href="{{ route('keranjang.index') }}">Periksa keranjang</a></li>
                    <li><a href="{{ route('login') }}">Masuk sebagai pelanggan</a></li>
                </ul>
            </div>

            <div class="col">
                <h2 class="h6 text-white mb-3">Jam & Kontak</h2>
                <p class="text-white-50 small mb-2">
                    <i class="bi bi-clock me-2" aria-hidden="true"></i>{{ $infoToko?->jam_buka ?? 'Jam operasional belum diatur.' }}
                </p>
                @if ($infoToko?->no_whatsapp)
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm mt-2">
                        <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Hubungi kami
                    </a>
                @else
                    <span class="text-white-50 small">Kontak WhatsApp belum tersedia.</span>
                @endif
            </div>
        </div>

        <hr class="footer-divider my-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 text-white-50 small">
            <span>&copy; {{ date('Y') }} Dapur Ayam Geprek.</span>
            <a class="footer-admin-link" href="{{ route('admin.login') }}">Masuk Admin</a>
        </div>
    </div>
</footer>
