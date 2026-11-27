@extends('layouts.app')

@section('title', 'Katering Ayam Geprek Fresh & Halal')

@section('content')
@php
    $menuUnggulan = $menuFavorit->first();
@endphp

<section class="hero-section">
    <div class="container position-relative py-5 py-lg-0">
        <div class="row align-items-center g-5 min-vh-75">
            <div class="col-lg-6 py-lg-5" data-reveal>
                <span class="hero-eyebrow"><i class="bi bi-patch-check-fill me-2"></i>Katering Ayam Geprek #1 <span class="mx-1">•</span> Fresh &amp; Halal</span>
                <h1 class="display-3 fw-bold text-white mt-4 mb-3">Acara makin seru,<br><span class="hero-highlight">makan makin nikmat.</span></h1>
                <p class="lead text-white-75 mb-4">Ayam geprek hangat, sambal segar, dan paket katering yang siap bikin setiap momen lebih berkesan.</p>
                <div class="d-flex flex-column flex-sm-row gap-3 mb-5">
                    <a href="{{ route('menu.katalog') }}" class="btn btn-light btn-lg text-danger fw-bold px-4">Pesan Sekarang <i class="bi bi-arrow-up-right ms-2"></i></a>
                    <a href="{{ route('menu.katalog') }}" class="btn btn-outline-light btn-lg fw-semibold px-4">Lihat Katalog Menu</a>
                </div>
                <div class="row g-3 hero-promises">
                    <div class="col-6 col-sm-4"><div class="d-flex align-items-center gap-2"><i class="bi bi-leaf"></i><span>100% Bahan Segar</span></div></div>
                    <div class="col-6 col-sm-4"><div class="d-flex align-items-center gap-2"><i class="bi bi-box2-heart"></i><span>Siap Pesanan Besar</span></div></div>
                    <div class="col-6 col-sm-4"><div class="d-flex align-items-center gap-2"><i class="bi bi-clock-history"></i><span>Tepat Waktu</span></div></div>
                </div>
            </div>
            <div class="col-lg-6" data-reveal>
                <div class="hero-showcase mx-auto">
                    <div class="hero-image-frame">
                        @if ($menuUnggulan && $menuUnggulan->foto)
                            <img src="{{ asset('storage/' . $menuUnggulan->foto) }}" alt="{{ $menuUnggulan->nama_menu }}" class="hero-food-image">
                        @else
                            <div class="hero-food-fallback">
                                <span class="hero-fallback-glow"></span>
                                <i class="bi bi-egg-fried"></i>
                                <span>Hangat, pedas, bikin nagih!</span>
                            </div>
                        @endif
                        <div class="hero-image-shade"></div>
                        <div class="hero-image-caption">
                            <span class="badge rounded-pill bg-warning text-dark mb-2"><i class="bi bi-star-fill me-1"></i> Favorit pelanggan</span>
                            <h2 class="h4 text-white fw-bold mb-1">{{ $menuUnggulan->nama_menu ?? 'Ayam Geprek Spesial' }}</h2>
                            <span class="text-white-75">Dibuat fresh setiap hari</span>
                        </div>
                    </div>
                    <div class="hero-float-card hero-float-top"><i class="bi bi-fire"></i><span><strong>Sambal</strong><small>Diracik segar</small></span></div>
                    <div class="hero-float-card hero-float-bottom"><i class="bi bi-cash-coin"></i><span><small>Mulai dari</small><strong>Rp {{ number_format($menuUnggulan->harga ?? 18000, 0, ',', '.') }}</strong></span></div>
                    <span class="hero-decor hero-decor-one"></span><span class="hero-decor hero-decor-two"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5 py-lg-6">
    <div class="section-heading text-center mb-5" data-reveal>
        <span class="section-kicker">Dari dapur kami, untuk momenmu</span>
        <h2 class="section-title">Kenapa Memilih Dapur Ayam Geprek?</h2>
        <p class="text-secondary mb-0">Rasa rumahan yang disiapkan dengan perhatian di setiap porsinya.</p>
    </div>
    <div class="row g-4">
        <div class="col-sm-6 col-lg-3" data-reveal><article class="feature-card"><span class="feature-icon"><i class="bi bi-brightness-high"></i></span><h3 class="h5 fw-bold">Selalu Fresh</h3><p class="text-secondary mb-0">Dimasak mendekati waktu pengiriman agar rasa dan kualitas tetap terjaga.</p></article></div>
        <div class="col-sm-6 col-lg-3" data-reveal><article class="feature-card"><span class="feature-icon"><i class="bi bi-patch-check"></i></span><h3 class="h5 fw-bold">Bahan Pilihan</h3><p class="text-secondary mb-0">Bahan segar dan halal, dipilih untuk hidangan yang nyaman dinikmati.</p></article></div>
        <div class="col-sm-6 col-lg-3" data-reveal><article class="feature-card"><span class="feature-icon"><i class="bi bi-box-seam"></i></span><h3 class="h5 fw-bold">Paket Fleksibel</h3><p class="text-secondary mb-0">Pilihan menu untuk makan siang, rapat, syukuran, hingga acara keluarga.</p></article></div>
        <div class="col-sm-6 col-lg-3" data-reveal><article class="feature-card"><span class="feature-icon"><i class="bi bi-truck"></i></span><h3 class="h5 fw-bold">Antar Tepat Waktu</h3><p class="text-secondary mb-0">Pesanan disiapkan sesuai jadwal supaya acaranya berjalan lancar.</p></article></div>
    </div>
</section>

<section class="favorites-section py-5 py-lg-6">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4" data-reveal>
            <div><span class="section-kicker">Pilihan lezat untukmu</span><h2 class="section-title mb-0">Menu Favorit</h2></div>
            <a href="{{ route('menu.katalog') }}" class="btn btn-outline-danger rounded-pill px-4">Lihat semua menu <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        @if ($menuFavorit->isNotEmpty())
            <div class="row g-4">
                @foreach ($menuFavorit as $item)
                    <x-menu-card :menu="$item" />
                @endforeach
            </div>
        @else
            <div class="empty-state" data-reveal><i class="bi bi-egg-fried"></i><h3 class="h5 fw-bold mt-3">Menu favorit sedang disiapkan</h3><p class="text-secondary mb-0">Silakan kembali lagi nanti untuk melihat pilihan terbaru kami.</p></div>
        @endif
    </div>
</section>

<section class="container py-5 py-lg-6">
    <div class="section-heading text-center mb-5" data-reveal>
        <span class="section-kicker">Praktis dari awal sampai akhir</span>
        <h2 class="section-title">Cara Pemesanan Mudah</h2>
        <p class="text-secondary mb-0">Empat langkah sederhana, hidangan lezat siap menemani acara.</p>
    </div>
    <div class="row g-4 order-steps">
        <div class="col-6 col-lg-3" data-reveal><article class="order-step"><span class="step-number">01</span><i class="bi bi-grid-1x2"></i><h3 class="h6 fw-bold mt-3">Pilih Menu</h3><p class="small text-secondary mb-0">Temukan paket yang paling cocok.</p></article></div>
        <div class="col-6 col-lg-3" data-reveal><article class="order-step"><span class="step-number">02</span><i class="bi bi-bag-check"></i><h3 class="h6 fw-bold mt-3">Checkout</h3><p class="small text-secondary mb-0">Atur jumlah, jadwal, dan alamat.</p></article></div>
        <div class="col-6 col-lg-3" data-reveal><article class="order-step"><span class="step-number">03</span><i class="bi bi-credit-card-2-front"></i><h3 class="h6 fw-bold mt-3">Upload Bukti Bayar</h3><p class="small text-secondary mb-0">Kirim bukti transfer dengan mudah.</p></article></div>
        <div class="col-6 col-lg-3" data-reveal><article class="order-step"><span class="step-number">04</span><i class="bi bi-box2-heart"></i><h3 class="h6 fw-bold mt-3">Pesanan Diantar</h3><p class="small text-secondary mb-0">Kami antar sesuai jadwal pilihanmu.</p></article></div>
    </div>
</section>

<section class="gallery-section py-5 py-lg-6">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4" data-reveal>
            <div><span class="section-kicker">Momen yang sudah kami layani</span><h2 class="section-title mb-0">Galeri Dokumentasi Katering</h2></div>
            <span class="text-secondary small">Klik foto untuk memperbesar</span>
        </div>
        @if ($galeris->isNotEmpty())
            <div class="row g-3">
                @foreach ($galeris as $item)
                    <div class="col-6 col-lg-4" data-reveal>
                        <button type="button" class="gallery-tile" data-bs-toggle="modal" data-bs-target="#galleryLightbox" data-gallery-image="{{ asset('storage/' . $item->file_foto) }}" data-gallery-title="{{ $item->judul_foto }}" aria-label="Perbesar {{ $item->judul_foto }}">
                            <img src="{{ asset('storage/' . $item->file_foto) }}" alt="{{ $item->judul_foto }}" loading="lazy">
                            <span class="gallery-overlay"><strong>{{ $item->judul_foto }}</strong><small><i class="bi bi-zoom-in me-1"></i>Lihat foto</small></span>
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state" data-reveal><i class="bi bi-images"></i><h3 class="h5 fw-bold mt-3">Galeri segera hadir</h3><p class="text-secondary mb-0">Dokumentasi pesanan dan acara pelanggan akan tampil di sini.</p></div>
        @endif
    </div>
</section>

<div class="modal fade" id="galleryLightbox" tabindex="-1" aria-labelledby="galleryLightboxTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 bg-dark overflow-hidden">
            <div class="modal-header border-0 text-white"><h2 class="modal-title fs-6" id="galleryLightboxTitle"></h2><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body pt-0 text-center position-relative">
                <button type="button" class="btn btn-light rounded-circle gallery-lightbox-nav gallery-lightbox-prev" data-gallery-prev aria-label="Foto sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <img src="" alt="" id="galleryLightboxImage" class="img-fluid rounded-3 gallery-lightbox-image">
                <button type="button" class="btn btn-light rounded-circle gallery-lightbox-nav gallery-lightbox-next" data-gallery-next aria-label="Foto berikutnya"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
    </div>
</div>
@endsection
