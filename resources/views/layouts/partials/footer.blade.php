@php
    $infoToko = \App\Models\PengaturanWeb::first();
    $waNumber = $infoToko->no_whatsapp ?? '6281234567890';
    $waText   = urlencode('Halo Dapur Ayam Geprek, saya ingin berkonsultasi mengenai pemesanan katering.');
@endphp

<footer class="bg-dark text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold text-white mb-3">
                    <i class="bi bi-fire text-danger me-1"></i> Dapur Ayam Geprek
                </h5>
                <p class="text-secondary small mb-3">
                    Spesialis katering nasi kotak dan paket acara ayam geprek dengan sambal bawang segar. Siap melayani kebutuhan rapat kantor, seminar, syukuran, dan acara keluarga.
                </p>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                    <i class="bi bi-patch-check-fill me-1"></i>
                    {{ $infoToko->status_halal ?? 'Tersertifikasi Halal MUI' }}
                </span>
            </div>

            <div class="col-md-3">
                <h6 class="fw-bold text-white mb-3">Navigasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('menu.katalog') }}" class="text-secondary text-decoration-none">Katalog Menu</a></li>
                    <li><a href="{{ route('keranjang.index') }}" class="text-secondary text-decoration-none">Keranjang Belanja</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3">Jam Operasional & Kontak</h6>
                <p class="text-secondary small mb-2">
                    <i class="bi bi-clock text-danger me-2"></i>
                    {{ $infoToko->jam_buka ?? '08:00 - 20:00 WIB (Setiap Hari)' }}
                </p>
                <p class="text-secondary small mb-3">
                    <i class="bi bi-geo-alt text-danger me-2"></i> Pekanbaru, Riau
                </p>
                <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" class="btn btn-success btn-sm px-3">
                    <i class="bi bi-whatsapp me-1"></i> Konsultasi Katering via WA
                </a>
            </div>
        </div>

        <hr class="border-secondary my-4">
        <div class="text-center text-secondary small">
            &copy; {{ date('Y') }} Dapur Ayam Geprek. All rights reserved.
        </div>
    </div>
</footer>
