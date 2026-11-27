@php
    $infoToko = \App\Models\PengaturanWeb::first();
    $waNumber = $infoToko->no_whatsapp ?? '6281234567890';
    $waText   = urlencode('Halo Dapur Ayam Geprek, saya ingin berkonsultasi mengenai pemesanan katering.');
@endphp

<footer class="site-footer text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <h5 class="fw-bold text-white mb-3 d-flex align-items-center gap-2">
                    <span class="footer-brand-mark"><i class="bi bi-fire"></i></span> Dapur Ayam Geprek
                </h5>
                <p class="text-white-50 small mb-3 footer-copy">
                    Spesialis katering nasi kotak dan paket acara ayam geprek dengan sambal bawang segar. Siap melayani kebutuhan rapat kantor, seminar, syukuran, dan acara keluarga.
                </p>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                    <i class="bi bi-patch-check-fill me-1"></i>
                    {{ $infoToko->status_halal ?? 'Tersertifikasi Halal MUI' }}
                </span>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-white mb-3">Navigasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('menu.katalog') }}">Katalog Menu</a></li>
                    <li><a href="{{ route('keranjang.index') }}">Keranjang Belanja</a></li>
                    @auth
                        @if (Auth::user()->role === 'pelanggan')
                            <li><a href="{{ route('pelanggan.pesanan.index') }}">Riwayat Pesanan</a></li>
                        @endif
                    @endauth
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h6 class="fw-bold text-white mb-3">Jam Operasional & Kontak</h6>
                <p class="text-white-50 small mb-2">
                    <i class="bi bi-clock text-danger me-2"></i>
                    {{ $infoToko->jam_buka ?? '08:00 - 20:00 WIB (Setiap Hari)' }}
                </p>
                <p class="text-white-50 small mb-3">
                    <i class="bi bi-whatsapp text-success me-2"></i> {{ $waNumber }}
                </p>
                <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm px-3 rounded-pill">
                    <i class="bi bi-whatsapp me-1"></i> Konsultasi Katering via WA
                </a>
            </div>
        </div>

        <hr class="border-secondary my-4">
        <div class="text-center text-white-50 small">
            &copy; {{ date('Y') }} Dapur Ayam Geprek. All rights reserved.
        </div>
    </div>
</footer>
