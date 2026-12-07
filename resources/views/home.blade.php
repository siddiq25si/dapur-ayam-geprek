@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php
    $menuUnggulan = $menuCarousel->first() ?? $menuFavorit->first();
    $fotoTentang = $galeris->first(fn ($item) => filled($item->file_foto));
    $heroSlides = $menuCarousel->map(fn ($menu) => [
        'src' => asset('storage/' . $menu->foto),
        'alt' => 'Menu ' . $menu->nama_menu,
        'category' => $menu->kategori_menu,
        'name' => $menu->nama_menu,
        'price' => 'Rp ' . number_format($menu->harga, 0, ',', '.') . ' / porsi',
        'status' => $menu->stok_porsi <= 0
            ? 'Stok Habis'
            : ($menu->status_menu === 'Tersedia' ? null : 'Tidak Tersedia'),
    ])->values();
    $heroStatus = $heroSlides->first()['status'] ?? null;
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
                <h1 class="display-3 fw-bold mb-3">Ayam geprek untuk momen bersama.</h1>
                <p class="hero-intro mb-4">
                    Pilihan paket kotak dan hidangan katering untuk rapat, syukuran, atau acara keluarga.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
                    <a href="{{ route('menu.katalog') }}" class="btn btn-gold btn-lg fw-bold px-4">Lihat Katalog Menu</a>
                    <a href="{{ route('home') }}#tentang-dapur" class="btn btn-outline-light btn-lg fw-semibold px-4">Tentang Dapur</a>
                </div>
                <ul class="hero-promises list-unstyled d-flex flex-column flex-sm-row flex-wrap gap-3 gap-lg-4 mb-0">
                    <li><i class="bi bi-box-seam me-2" aria-hidden="true"></i>Paket kotak dan acara</li>
                    <li><i class="bi bi-calendar-check me-2" aria-hidden="true"></i>Jadwal antar dipilih saat checkout</li>
                    <li><i class="bi bi-receipt me-2" aria-hidden="true"></i>Status pesanan mudah dipantau</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="hero-showcase">
                    <div class="hero-image-frame"
                         @if ($heroSlides->count() > 1)
                             data-hero-carousel
                             role="region"
                             aria-label="Foto menu pilihan"
                             aria-roledescription="carousel"
                         @endif>
                        @if ($menuUnggulan?->foto)
                            <img src="{{ asset('storage/' . $menuUnggulan->foto) }}"
                                 alt="Menu {{ $menuUnggulan->nama_menu }}"
                                 width="900" height="1000"
                                 class="hero-food-image"
                                 data-hero-image
                                 fetchpriority="high">
                            <div class="hero-food-fallback" data-hero-fallback role="img"
                                 aria-label="Foto menu belum tersedia" hidden>
                                <i class="bi bi-egg-fried" aria-hidden="true"></i>
                                <span>Foto menu belum tersedia</span>
                            </div>
                        @else
                            <div class="hero-food-fallback" role="img" aria-label="Foto menu unggulan belum tersedia">
                                <i class="bi bi-egg-fried" aria-hidden="true"></i>
                                <span>Foto menu belum tersedia</span>
                            </div>
                        @endif
                        @if ($menuUnggulan)
                            <div class="hero-image-shade"></div>
                            <div class="hero-image-caption">
                                <span class="hero-menu-category" data-hero-category>{{ $menuUnggulan->kategori_menu }}</span>
                                <span class="badge stock-badge hero-menu-status" data-hero-status @if (!$heroStatus) hidden @endif>{{ $heroStatus }}</span>
                                <h2 class="h4 text-white fw-bold mb-1" data-hero-title>{{ $menuUnggulan->nama_menu }}</h2>
                                <span class="text-white-75 tabular-nums" data-hero-price>Rp {{ number_format($menuUnggulan->harga, 0, ',', '.') }} / porsi</span>
                            </div>
                        @endif
                        @if ($heroSlides->count() > 1)
                            <div class="hero-carousel-controls" data-hero-controls hidden>
                                <button type="button" class="hero-carousel-control hero-carousel-control--previous"
                                        data-hero-previous aria-label="Menu sebelumnya">
                                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                </button>
                                <span class="hero-carousel-count" data-hero-count aria-hidden="true">1 / {{ $heroSlides->count() }}</span>
                                <button type="button" class="hero-carousel-control hero-carousel-control--next"
                                        data-hero-next aria-label="Menu berikutnya">
                                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                </button>
                            </div>
                            <p class="visually-hidden" data-hero-announcement aria-live="polite" aria-atomic="true"></p>
                            <script type="application/json" data-hero-slides>@json($heroSlides)</script>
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

<section class="benefit-section" aria-label="Keunggulan layanan">
    <div class="container">
        <ul class="benefit-list list-unstyled mb-0">
            <li>
                <i class="bi bi-egg-fried" aria-hidden="true"></i>
                <div><h2 class="h6 fw-bold mb-1">Menu ayam geprek</h2><p class="text-secondary mb-0">Pilihan menu untuk makan bersama.</p></div>
            </li>
            <li>
                <i class="bi bi-box-seam" aria-hidden="true"></i>
                <div><h2 class="h6 fw-bold mb-1">Paket kotak & acara</h2><p class="text-secondary mb-0">Paket untuk rapat dan acara keluarga.</p></div>
            </li>
            <li>
                <i class="bi bi-calendar-check" aria-hidden="true"></i>
                <div><h2 class="h6 fw-bold mb-1">Pilih jadwal antar</h2><p class="text-secondary mb-0">Atur tanggal dan jam saat checkout.</p></div>
            </li>
            <li>
                <i class="bi bi-receipt" aria-hidden="true"></i>
                <div><h2 class="h6 fw-bold mb-1">Pantau pesanan</h2><p class="text-secondary mb-0">Lihat progres pesanan dari akun Anda.</p></div>
            </li>
        </ul>
    </div>
</section>

<section class="favorites-section py-5 py-lg-6">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
            <div>
                <span class="section-kicker">Pilihan dari katalog</span>
                <h2 class="section-title mb-0" id="menu-unggulan">Menu untuk acara Anda</h2>
            </div>
            <a href="{{ route('menu.katalog') }}" class="btn btn-outline-dark px-4">Jelajahi semua menu</a>
        </div>
        @if ($menuFavorit->isNotEmpty())
            <div class="menu-bento-grid">
                @foreach ($menuFavorit as $item)
                    <x-menu-card :menu="$item" :bento="true" :featured="$loop->first" />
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

<section class="about-section py-5 py-lg-6" id="tentang-dapur">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6">
                <div class="about-photo-frame">
                    @if ($fotoTentang)
                        <img src="{{ asset('storage/' . $fotoTentang->file_foto) }}"
                             alt="{{ $fotoTentang->judul_foto }}"
                             width="1000" height="760" loading="lazy">
                    @elseif ($menuUnggulan?->foto)
                        <img src="{{ asset('storage/' . $menuUnggulan->foto) }}"
                             alt="Menu {{ $menuUnggulan->nama_menu }}"
                             width="1000" height="760" loading="lazy">
                    @else
                        <div class="about-photo-fallback" role="img" aria-label="Foto dapur belum tersedia">
                            <i class="bi bi-egg-fried" aria-hidden="true"></i>
                            <span>Foto dapur belum tersedia</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <span class="section-kicker">Tentang Dapur Kami</span>
                <h2 class="section-title">Hidangan untuk dibagikan di meja yang sama.</h2>
                <p class="about-copy">
                    Dapur Ayam Geprek menyediakan pilihan paket kotak, paket acara, lauk tambahan, dan minuman.
                    Pilih menu di katalog, tentukan jumlah porsi, lalu isi jadwal dan alamat pengantaran saat checkout.
                </p>
                <ul class="about-list list-unstyled">
                    <li><i class="bi bi-check2" aria-hidden="true"></i> Pilihan menu tersusun berdasarkan kategori.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i> Detail pengantaran diisi saat membuat pesanan.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i> Status pesanan dapat dilihat dari halaman pelanggan.</li>
                </ul>
                <a href="{{ route('menu.katalog') }}" class="btn btn-dark px-4">Lihat pilihan menu</a>
            </div>
        </div>
    </div>
</section>

<section class="gallery-section py-5 py-lg-6">
    <div class="container" id="galeri-katering">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
            <div>
                <span class="section-kicker">Dokumentasi pesanan</span>
                <h2 class="section-title mb-0">Suasana dari galeri kami</h2>
            </div>
            @if ($galeris->isNotEmpty())
                <span class="text-secondary small">Pilih foto untuk melihat ukuran penuh</span>
            @endif
        </div>
        @if ($galeris->isNotEmpty())
            <div class="gallery-strip">
                @foreach ($galeris as $item)
                    @if ($item->file_foto)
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
                    @else
                        <div class="gallery-tile gallery-tile-fallback" role="img" aria-label="Foto {{ $item->judul_foto }} belum tersedia">
                            <i class="bi bi-images" aria-hidden="true"></i>
                            <span>{{ $item->judul_foto ?: 'Foto galeri belum tersedia' }}</span>
                        </div>
                    @endif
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

<section class="cta-section">
    <div class="container cta-content">
        <div>
            <span class="section-kicker">Untuk acara berikutnya</span>
            <h2 class="section-title mb-2">Mulai susun pesanan katering Anda.</h2>
            <p class="mb-0">Pilih menu dan lengkapi jadwal pengantaran melalui katalog.</p>
        </div>
        <a href="{{ route('menu.katalog') }}" class="btn btn-gold btn-lg">Buka katalog menu</a>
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
