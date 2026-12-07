@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php
    $menuUnggulan = $menuFavorit->first();
@endphp

<section class="hero-section">
    <div class="container py-5 py-lg-6">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6 hero-copy">
                @if ($pengaturan?->status_halal)
                    <p class="hero-eyebrow mb-3">
                        <i class="bi bi-patch-check-fill me-2" aria-hidden="true"></i>{{ $pengaturan->status_halal }}
                    </p>
                @endif
                <h1 class="display-3 fw-bold mb-3">Ayam geprek untuk makan bersama.</h1>
                <p class="hero-intro mb-4">
                    Pilihan paket kotak dan hidangan katering untuk rapat, syukuran, atau acara keluarga.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
                    <a href="{{ route('menu.katalog') }}" class="btn btn-light btn-lg text-danger fw-bold px-4">Pesan Katering</a>
                    <a href="{{ route('menu.katalog') }}" class="btn btn-outline-light btn-lg fw-semibold px-4">Lihat Semua Menu</a>
                </div>
                <ul class="hero-promises list-unstyled d-flex flex-column flex-sm-row flex-wrap gap-3 gap-lg-4 mb-0">
                    <li><i class="bi bi-box-seam me-2" aria-hidden="true"></i>Paket kotak dan acara</li>
                    <li><i class="bi bi-calendar-check me-2" aria-hidden="true"></i>Jadwal antar dipilih saat checkout</li>
                    <li><i class="bi bi-receipt me-2" aria-hidden="true"></i>Status pesanan mudah dipantau</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="hero-showcase">
                    <div class="hero-image-frame">
                        @if ($menuUnggulan?->foto)
                            <img src="{{ asset('storage/' . $menuUnggulan->foto) }}"
                                 alt="Menu {{ $menuUnggulan->nama_menu }}"
                                 width="900" height="1000"
                                 class="hero-food-image"
                                 fetchpriority="high">
                        @else
                            <div class="hero-food-fallback" role="img" aria-label="Foto menu unggulan belum tersedia">
                                <i class="bi bi-egg-fried" aria-hidden="true"></i>
                                <span>Foto menu belum tersedia</span>
                            </div>
                        @endif
                        @if ($menuUnggulan)
                            <div class="hero-image-shade"></div>
                            <div class="hero-image-caption">
                                <span class="hero-menu-category">{{ $menuUnggulan->kategori_menu }}</span>
                                <h2 class="h4 text-white fw-bold mb-1">{{ $menuUnggulan->nama_menu }}</h2>
                                <span class="text-white-75 tabular-nums">Rp {{ number_format($menuUnggulan->harga, 0, ',', '.') }} / porsi</span>
                            </div>
                        @endif
                    </div>
                    <aside class="operation-card" aria-label="Jam operasional toko">
                        <i class="bi bi-clock" aria-hidden="true"></i>
                        <div>
                            <span class="d-block small">Jam operasional</span>
                            <strong>{{ $pengaturan->jam_buka ?? 'Informasi belum tersedia.' }}</strong>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5 py-lg-6">
    <div class="benefit-heading mb-4">
        <span class="section-kicker">Untuk santap bersama</span>
        <h2 class="section-title mb-2">Katering yang mengikuti kebutuhan acara</h2>
        <p class="text-secondary mb-0">Pilih menu, atur jumlah porsi, lalu tentukan waktu dan lokasi pengantaran.</p>
    </div>
    <ul class="benefit-list list-unstyled mb-0">
        <li>
            <i class="bi bi-box-seam" aria-hidden="true"></i>
            <div><h3 class="h6 fw-bold mb-1">Paket kotak dan acara</h3><p class="text-secondary mb-0">Pilihan hidangan untuk makan siang, rapat, dan pertemuan keluarga.</p></div>
        </li>
        <li>
            <i class="bi bi-calendar-check" aria-hidden="true"></i>
            <div><h3 class="h6 fw-bold mb-1">Jadwal pengantaran jelas</h3><p class="text-secondary mb-0">Pilih tanggal dan jam pengantaran saat menyelesaikan pesanan.</p></div>
        </li>
        <li>
            <i class="bi bi-clipboard-check" aria-hidden="true"></i>
            <div><h3 class="h6 fw-bold mb-1">Progres pesanan tercatat</h3><p class="text-secondary mb-0">Lihat status pesanan dan verifikasi pembayaran dari akun pelanggan.</p></div>
        </li>
    </ul>
</section>

<section class="favorites-section py-5 py-lg-6">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
            <div>
                <span class="section-kicker">Pilihan dari katalog</span>
                <h2 class="section-title mb-0">Menu yang dapat dipesan</h2>
            </div>
            <a href="{{ route('menu.katalog') }}" class="btn btn-outline-danger px-4">Lihat semua menu</a>
        </div>
        @if ($menuFavorit->isNotEmpty())
            <div class="row g-4">
                @foreach ($menuFavorit as $item)
                    <x-menu-card :menu="$item" />
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-egg-fried" aria-hidden="true"></i>
                <h3 class="h5 fw-bold mt-3">Menu sedang disiapkan</h3>
                <p class="text-secondary mb-0">Belum ada menu yang dapat ditampilkan. Silakan kembali lagi nanti.</p>
            </div>
        @endif
    </div>
</section>

<section class="gallery-section py-5 py-lg-6">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
            <div>
                <span class="section-kicker">Dokumentasi pesanan</span>
                <h2 class="section-title mb-0">Galeri katering</h2>
            </div>
            @if ($galeris->isNotEmpty())
                <span class="text-secondary small">Pilih foto untuk melihat ukuran penuh</span>
            @endif
        </div>
        @if ($galeris->isNotEmpty())
            <div class="row g-3">
                @foreach ($galeris as $item)
                    <div class="col-6 col-lg-4">
                        <button type="button" class="gallery-tile" data-bs-toggle="modal" data-bs-target="#galleryLightbox"
                                data-gallery-image="{{ asset('storage/' . $item->file_foto) }}"
                                data-gallery-title="{{ $item->judul_foto }}"
                                aria-label="Perbesar foto: {{ $item->judul_foto }}">
                            <img src="{{ asset('storage/' . $item->file_foto) }}"
                                 alt="{{ $item->judul_foto }}"
                                 width="900" height="675"
                                 loading="lazy">
                            <span class="gallery-overlay">
                                <strong>{{ $item->judul_foto }}</strong>
                                <small><i class="bi bi-zoom-in me-1" aria-hidden="true"></i>Lihat foto</small>
                            </span>
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-images" aria-hidden="true"></i>
                <h3 class="h5 fw-bold mt-3">Belum ada dokumentasi</h3>
                <p class="text-secondary mb-0">Foto kegiatan katering akan tampil di sini setelah ditambahkan.</p>
            </div>
        @endif
    </div>
</section>

@if ($galeris->isNotEmpty())
    <div class="modal fade" id="galleryLightbox" tabindex="-1" aria-labelledby="galleryLightboxTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 bg-dark overflow-hidden">
                <div class="modal-header border-0 text-white">
                    <h2 class="modal-title fs-6" id="galleryLightboxTitle"></h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup foto"></button>
                </div>
                <div class="modal-body pt-0 text-center position-relative">
                    <button type="button" class="btn btn-light gallery-lightbox-nav gallery-lightbox-prev" data-gallery-prev aria-label="Foto sebelumnya">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <img src="" alt="" id="galleryLightboxImage" class="img-fluid rounded-3 gallery-lightbox-image" width="1600" height="1200">
                    <button type="button" class="btn btn-light gallery-lightbox-nav gallery-lightbox-next" data-gallery-next aria-label="Foto berikutnya">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
