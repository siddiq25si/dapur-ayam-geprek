@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Banner -->
<section class="bg-danger text-white py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-star-fill me-1"></i> Spesialis Katering Nasi Kotak & Acara
                </span>
                <h1 class="display-5 fw-bold mb-3">Nikmati Pedasnya Ayam Geprek Juara!</h1>
                <p class="lead text-white-50 mb-4">
                    Pesan katering ayam geprek krispi dengan sambal bawang segar untuk rapat kantor, seminar, ulang tahun, hingga acara keluarga. Praktis, higienis, dan tepat waktu.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('menu.katalog') }}" class="btn btn-light text-danger btn-lg fw-bold px-4">
                        <i class="bi bi-grid-fill me-1"></i> Lihat Semua Menu
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                            Daftar Pelanggan
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="bg-white text-dark rounded-4 p-4 shadow-lg">
                    <div class="bg-danger-subtle text-danger rounded-4 py-5 mb-3">
                        <i class="bi bi-fire" style="font-size: 4rem;"></i>
                        <h4 class="fw-bold mt-2 mb-0">Paket Katering Siap Antar</h4>
                    </div>
                    <div class="d-flex justify-content-around text-center small">
                        <div>
                            <div class="fw-bold fs-6 text-danger">100% Halal</div>
                            <span class="text-muted">Bahan Segar</span>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <div class="fw-bold fs-6 text-danger">Level 1 - 5</div>
                            <span class="text-muted">Sambal Bawang</span>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <div class="fw-bold fs-6 text-danger">Tepat Waktu</div>
                            <span class="text-muted">Pengantaran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Favorit -->
<section class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <span class="text-danger fw-bold small text-uppercase">Pilihan Terpopuler</span>
            <h2 class="fw-bold mb-0">Menu Favorit Pelanggan</h2>
        </div>
        <a href="{{ route('menu.katalog') }}" class="btn btn-outline-danger fw-semibold">
            Lihat Semua Menu <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        @forelse ($menuFavorit as $item)
            <x-menu-card :menu="$item" />
        @empty
            <div class="col-12 text-center py-5 text-muted">
                Belum ada menu yang tersedia saat ini.
            </div>
        @endforelse
    </div>
</section>

<!-- Alur Pemesanan Katering -->
<section class="bg-white py-5 border-top">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold">Cara Mudah Pesan Katering</h3>
            <p class="text-muted">Hanya 4 langkah praktis dari pemilihan menu hingga pesanan tiba di lokasi acara Anda.</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="badge bg-danger rounded-circle fs-5 mb-3" style="width: 42px; height: 42px; line-height: 28px;">1</div>
                    <h6 class="fw-bold">Pilih Menu & Porsi</h6>
                    <p class="text-muted small mb-0">Tentukan paket kotak atau acara sesuai kebutuhan jumlah tamu.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="badge bg-danger rounded-circle fs-5 mb-3" style="width: 42px; height: 42px; line-height: 28px;">2</div>
                    <h6 class="fw-bold">Isi Jadwal & Alamat</h6>
                    <p class="text-muted small mb-0">Masukkan tanggal pengantaran dan alamat lengkap lokasi acara.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="badge bg-danger rounded-circle fs-5 mb-3" style="width: 42px; height: 42px; line-height: 28px;">3</div>
                    <h6 class="fw-bold">Upload Bukti Transfer</h6>
                    <p class="text-muted small mb-0">Lakukan pembayaran dan unggah foto bukti transfer pada riwayat pesanan.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="badge bg-danger rounded-circle fs-5 mb-3" style="width: 42px; height: 42px; line-height: 28px;">4</div>
                    <h6 class="fw-bold">Pesanan Diproses & Dikirim</h6>
                    <p class="text-muted small mb-0">Pantau status masakan hingga kurir mengantarkan pesanan ke lokasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
